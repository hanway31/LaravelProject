<?php

namespace App\Http\Controllers;

use App\Exports\OrdersExport;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $ordersCount = Order::count();
        $totalSpent = Order::sum('total');
        $orders = Order::with(['user', 'products'])->latest()->paginate(10);

        return View::make('dashboard', compact('ordersCount', 'totalSpent', 'orders'));
    }

    public function orders()
    {
        $orders = Order::with(['user', 'products'])->latest()->paginate(10);
        return View::make('admin.orders.index', compact('orders'));
    }

    public function createOrder()
    {
        $categories = Category::all();
        $users = User::all();
        return View::make('admin.orders.create', compact('categories', 'users'));
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $order = Order::create(['user_id' => $validated['user_id'], 'total' => 0, 'status' => 'pending']);
        $total = 0;

        foreach ($validated['products'] as $productData) {
            $product = Product::find($productData['id']);
            $order->products()->attach($product->id, ['quantity' => $productData['quantity']]);
            $total += $product->price * $productData['quantity'];
        }

        $order->update(['total' => $total]);

        return Redirect::route('admin.orders')->with('success', 'Замовлення створено.');
    }

    public function editOrder(Order $order)
    {
        $categories = Category::all();
        $users = User::all();
        $products = Product::all();
        return View::make('admin.orders.edit', compact('order', 'categories', 'users', 'products'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,completed,cancelled',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $order->update([
            'user_id' => $validated['user_id'],
            'status' => $validated['status'],
        ]);

        $total = 0;
        $order->products()->detach();

        foreach ($validated['products'] as $productData) {
            $product = Product::find($productData['id']);
            $order->products()->attach($product->id, ['quantity' => $productData['quantity']]);
            $total += $product->price * $productData['quantity'];
        }

        $order->update(['total' => $total]);

        return Redirect::route('dashboard')->with('success', 'Замовлення оновлено.');
    }

    public function destroyOrder(Order $order)
    {
        $order->delete();
        return Redirect::route('dashboard')->with('success', 'Замовлення видалено.');
    }

    public function exportOrders()
    {
        return Excel::download(new OrdersExport, 'orders.xlsx');
    }

    public function getProductsByCategory(Request $request, $category_id): JsonResponse
    {
        $products = Product::where('category_id', $category_id)
            ->where('is_active', true)
            ->get(['id', 'name']);

        $popular_product_ids = Order::whereHas('products', fn ($query) => $query->where('category_id', $category_id))
            ->with('products')
            ->get()
            ->flatMap(fn ($order) => $order->products->pluck('id'))
            ->countBy()
            ->sortDesc()
            ->take(5)
            ->keys();

        $recommended_products = Product::whereIn('id', $popular_product_ids)
            ->where('is_active', true)
            ->get(['id', 'name'])
            ->map(fn ($product) => ['id' => $product->id, 'text' => $product->name . ' (популярний)']);

        $products = $products->map(fn ($product) => ['id' => $product->id, 'text' => $product->name])
            ->merge($recommended_products)
            ->unique('id');

        return response()->json($products);
    }

    public function products()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return View::make('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return View::make('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $product = Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->hasFile('images')) {
            Log::info('Found ' . count($request->file('images')) . ' images in request');
            $isFirst = true;
            foreach ($request->file('images') as $index => $image) {
                if ($image->isValid()) {
                    Log::info("Processing image {$index}: " . $image->getClientOriginalName());
                    try {
                        $path = $image->store('public/images');
                        Log::info("Image {$index} stored at: " . $path);
                        $product->images()->create([
                            'image_path' => str_replace('public/', '', $path),
                            'is_primary' => $isFirst,
                        ]);
                        Log::info("Image {$index} record created in product_images");
                        $isFirst = false;
                    } catch (\Exception $e) {
                        Log::error("Error processing image {$index}: " . $e->getMessage());
                    }
                } else {
                    Log::warning("Image {$index} is not valid: " . $image->getClientOriginalName());
                }
            }
        } else {
            Log::info('No images found in request');
        }

        return Redirect::route('admin.products')->with('success', 'Продукт створено.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return View::make('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        try {
            Log::info('Starting update for product #' . $product->id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
                'is_active' => 'nullable|in:on', // Змінили правило валідації
                'images.*' => 'nullable|image|max:2048',
            ]);

            $isActiveValue = isset($validated['is_active']) && $validated['is_active'] === 'on';
            Log::info('Validated data: ' . json_encode($validated));
            Log::info('Updating product #' . $product->id . ' with is_active: ' . ($isActiveValue ? 'true' : 'false'));

            $updated = $product->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'category_id' => $validated['category_id'],
                'is_active' => $isActiveValue,
            ]);

            Log::info('Update result for product #' . $product->id . ': ' . ($updated ? 'success' : 'failed'));

            if ($request->hasFile('images')) {
                if ($product->images()->exists()) {
                    foreach ($product->images as $image) {
                        Storage::delete('public/' . $image->image_path);
                    }
                    $product->images()->delete();
                }
                $isFirst = true;
                foreach ($request->file('images') as $image) {
                    if ($image->isValid()) {
                        $path = $image->store('public/images');
                        $product->images()->create([
                            'image_path' => str_replace('public/', '', $path),
                            'is_primary' => $isFirst,
                        ]);
                        $isFirst = false;
                    }
                }
            }

            return Redirect::route('admin.products')->with('success', 'Продукт оновлено.');
        } catch (\Exception $e) {
            Log::error('Error updating product #' . $product->id . ': ' . $e->getMessage());
            return Redirect::back()->with('error', 'Помилка оновлення продукту: ' . $e->getMessage())->withInput();
        }
    }

    public function destroyProduct(Product $product)
    {
        if ($product->images()->exists()) {
            foreach ($product->images as $image) {
                Storage::delete('public/' . $image->image_path);
            }
        }
        $product->delete();
        return Redirect::route('admin.products')->with('success', 'Продукт видалено.');
    }

    public function categories()
    {
        $categories = Category::latest()->paginate(10);
        return View::make('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return View::make('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return Redirect::route('admin.categories')->with('success', 'Категорію створено.');
    }

    public function editCategory(Category $category)
    {
        return View::make('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($validated);

        return Redirect::route('admin.categories')->with('success', 'Категорію оновлено.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return Redirect::route('admin.categories')->with('success', 'Категорію видалено.');
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return View::make('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return View::make('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'is_admin' => 'boolean',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'is_admin' => $request->has('is_admin'),
        ]);

        return Redirect::route('admin.users')->with('success', 'Користувача створено.');
    }

    public function editUser(User $user)
    {
        return View::make('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        try {
            Log::info('Starting update for user #' . $user->id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'password' => 'nullable|string|min:8|confirmed',
                'is_admin' => 'nullable|in:on', // Зміна правила для чекбокса
            ]);

            $isAdminValue = isset($validated['is_admin']) && $validated['is_admin'] === 'on';
            Log::info('Validated data: ' . json_encode($validated));
            Log::info('Updating user #' . $user->id . ' with is_admin: ' . ($isAdminValue ? 'true' : 'false'));

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_admin' => $isAdminValue, // Оновлення з правильним булевим значенням
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => bcrypt($validated['password'])]);
            }

            Log::info('Update result for user #' . $user->id . ': success');

            return Redirect::route('admin.users')->with('success', 'Користувача оновлено.');
        } catch (\Exception $e) {
            Log::error('Error updating user #' . $user->id . ': ' . $e->getMessage());
            return Redirect::back()->with('error', 'Помилка оновлення користувача: ' . $e->getMessage())->withInput();
        }
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return Redirect::route('admin.users')->with('success', 'Користувача видалено.');
    }
}
