<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UserView;
use App\Models\RecommendationFeedback;
use App\Models\Weight;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        $query->orderByDesc('is_active');

        // Фільтрація по категорії
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Мінімальна ціна
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        // Максимальна ціна
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Пошук по назві або опису
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // Отримати продукти з пагінацією та зберегти фільтри в query string
        $products = $query->paginate(8)->withQueryString();

        // Усі категорії для фільтра
        $categories = Category::all();

        // Показати рекомендовані товари тільки якщо немає фільтрів
        $recommendedProducts = null;
        if (!$request->hasAny(['category_id', 'price_min', 'price_max', 'search'])) {
            $recommendedProducts = Product::inRandomOrder()->take(4)->get();
        }

        return view('welcome', compact('products', 'categories', 'recommendedProducts'));
    }
    public function show($id)
    {
        try {
            $product = Product::with('category', 'images')->findOrFail($id);

            if (Auth::check()) {
                UserView::create([
                    'user_id' => Auth::id(),
                    'product_id' => $id,
                ]);
                $product->increment('views');
            }

            // Зберігаємо ID поточного продукту в сесії для використання в feedback
            Session::put('current_product_id', $product->id);

            $recommendations = Product::getRecommendations($product);

            Log::info('Product page loaded', [
                'product_id' => $product->id,
                'recommendation_count' => $recommendations['products']->count(),
            ]);

            return view('products.show', [
                'product' => $product,
                'recommendation' => [
                    'title' => $recommendations['title'],
                    'products' => $recommendations['products'],
                    'show_feedback_buttons' => $recommendations['show_feedback_buttons'],
                ]
            ]);
        } catch (ModelNotFoundException $e) {
            return redirect()->route('home')->with('error', 'Продукт не знайдено.');
        } catch (\Exception $e) {
            Log::error('Error loading product page', [
                'product_id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('home')->with('error', 'Не вдалося завантажити сторінку товару.');
        }
    }

    public function dashboard()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect('/')->with('error', 'Доступ заборонено.');
        }

        $ordersCount = Order::count();
        $totalSpent = Order::sum('total');
        $orders = Order::with('user')->latest()->paginate(10);

        return view('dashboard', compact('ordersCount', 'totalSpent', 'orders'));
    }

    public function filterRecommendations(Request $request)
    {
        try {
            $productId = $request->input('product_id');
            $maxPrice = $request->input('max_price');

            if (!$productId) {
                return response()->json(['error' => 'Product ID is required'], 400);
            }

            $product = Product::findOrFail($productId);

            $recommendations = Product::getRecommendations($product);
            $products = $recommendations['products'];

            if ($maxPrice) {
                $products = $products->filter(function ($p) use ($maxPrice) {
                    return $p->price <= $maxPrice;
                });
            }

            $recommendations['products'] = $products->take(5);

            $html = view('partials.recommendations', [
                'recommendation' => $recommendations
            ])->render();

            return response()->json(['html' => $html]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Product not found'], 404);
        } catch (\Exception $e) {
            \Log::error('Error in filterRecommendations: ' . $e->getMessage());
            return response()->json(['error' => 'An unexpected error occurred'], 500);
        }
    }


    public function feedback(Request $request)
    {
        try {
            $productId = $request->input('product_id');
            $isUseful = $request->input('is_useful') === 'true';

            if (Auth::check()) {
                RecommendationFeedback::create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'is_useful' => $isUseful,
                ]);

                // Оновлення ваг на основі відгуку
                $recommendedProduct = Product::findOrFail($productId);
                $originalProduct = Product::findOrFail(Session::get('current_product_id'));
                $this->adjustWeights($isUseful, $recommendedProduct, $originalProduct);

                // Якщо відгук негативний, перевіряємо кількість негативних відгуків
                if (!$isUseful) {
                    $unusefulCount = $recommendedProduct->feedbacks()->where('is_useful', false)->count();
                    if ($unusefulCount >= 5) {
                        $recommendedProduct->update(['hidden_score' => ($recommendedProduct->hidden_score ?? 0) + 1]);
                        if ($recommendedProduct->hidden_score >= 3) {
                            $recommendedProduct->update(['is_active' => false]);
                        }
                    }
                }
            }

            return response()->json(['success' => true, 'is_useful' => $isUseful]);
        } catch (\Exception $e) {
            \Log::error('Error in feedback: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save feedback'], 500);
        }
    }

    private function adjustWeights($isUseful, $recommendedProduct, $originalProduct)
    {
        $adjustment = $isUseful ? 0.01 : -0.01;

        $factors = ['category', 'price', 'popularity', 'history'];
        $impactScores = [];

        // Оцінюємо вплив кожного фактора
        if ($recommendedProduct->category_id == $originalProduct->category_id) {
            $impactScores['category'] = 10;
        } else {
            $impactScores['category'] = 0;
        }

        $priceDifference = abs($recommendedProduct->price - $originalProduct->price);
        $impactScores['price'] = max(0, 10 - $priceDifference / 100);

        $impactScores['popularity'] = $recommendedProduct->views / 100;

        $userView = Auth::check() ? UserView::where('user_id', Auth::id())->where('product_id', $recommendedProduct->id)->exists() : false;
        $impactScores['history'] = $userView ? 5 : 0;

        // Знаходимо фактор із найбільшим впливом
        $maxImpactFactor = array_keys($impactScores, max($impactScores))[0];

        // Коригуємо вагу лише для фактора з найбільшим впливом
        $currentWeight = $this->getWeight($maxImpactFactor);
        $newWeight = min(max($currentWeight + $adjustment, 0.1), 0.5);
        Weight::updateOrCreate(['factor' => $maxImpactFactor], ['weight' => $newWeight]);
    }

    private function getWeight($factor)
    {
        return Weight::where('factor', $factor)->value('weight') ?? 0.3;
    }

    public function clearSession(Request $request, Product $product)
    {
        $sessionKey = 'recommended_products_' . $product->id;
        Session::forget($sessionKey);
        return response()->json(['success' => true]);
    }

    public function addToCart(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);

        if (!$product || !$product->is_active) {
            return redirect()->back()->with('error', 'Товар не знайдено або недоступний!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->primaryImage() ? $product->primaryImage()->image_path : null,
            ];
        }

        session()->put('cart', $cart);

        // Повертаємо на ту ж сторінку з флеш-повідомленням і ID продукту
        return redirect()->back()->with([
            'success' => 'Товар додано до кошика!',
            'product_id' => $product->id
        ]);
    }
}
