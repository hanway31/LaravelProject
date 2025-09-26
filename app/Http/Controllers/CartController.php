<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\RecommendationFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        Log::info('Cart retrieved', ['cart' => $cart]);

        $cartItems = collect($cart)->map(function ($item) {
            $product = Product::find($item['product_id']);
            if (!$product) {
                Log::warning('Product not found in cart', ['product_id' => $item['product_id']]);
            }
            $item['product'] = $product;
            return $item;
        })->filter(fn ($item) => $item['product']);

        Log::info('Cart items processed', ['cartItems' => $cartItems->toArray()]);

        // Ключ для кешування рекомендацій у сесії для поточного кошика
        $cartKey = 'cart_recommendations_' . md5(json_encode(array_keys($cart)));
        $recommendation = Session::get($cartKey, ['products' => collect([])]);

        if ($cartItems->isNotEmpty() && $recommendation['products']->isEmpty()) {
            try {
                // Отримуємо категорії з кошика
                $categories = $cartItems->pluck('product.category_id')->filter()->countBy()->sortDesc()->keys()->all();
                Log::info('Categories in cart', ['categories' => $categories]);

                if (!empty($categories)) {
                    $primaryCategory = $categories[0];
                    $firstProduct = $cartItems->firstWhere('product.category_id', $primaryCategory)['product'];
                    Log::info('Primary category selected for recommendations', [
                        'category_id' => $primaryCategory,
                        'product_id' => $firstProduct->id ?? 'not found'
                    ]);

                    if ($firstProduct && $firstProduct->category_id) {
                        $recommendation = Product::getRecommendations($firstProduct);
                        Log::info('Recommendations loaded', ['recommendation' => $recommendation]);
                        // Зберігаємо рекомендації в сесію
                        Session::put($cartKey, $recommendation);
                    } else {
                        Log::warning('No valid product found for primary category', ['category_id' => $primaryCategory]);
                        $recommendation = [
                            'title' => 'Рекомендовані продукти',
                            'products' => collect([]),
                            'show_feedback_buttons' => false,
                        ];
                    }
                } else {
                    Log::warning('No valid categories found for recommendations');
                    $recommendation = [
                        'title' => 'Рекомендовані продукти',
                        'products' => collect([]),
                        'show_feedback_buttons' => false,
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Error loading recommendations in cart', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $recommendation = [
                    'title' => 'Рекомендовані продукти',
                    'products' => collect([]),
                    'show_feedback_buttons' => false,
                ];
            }
        } else {
            Log::info('Using cached recommendations or cart is empty', ['cartKey' => $cartKey]);
        }

        return View::make('cart.index', ['cart' => $cartItems, 'recommendation' => $recommendation]);
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);
        $cart[$product->id] = [
            'product_id' => $product->id,
            'quantity' => ($cart[$product->id]['quantity'] ?? 0) + $request->quantity,
        ];

        Session::put('cart', $cart);

        // Очищаємо кеш рекомендацій при зміні кошика
        Session::forget('cart_recommendations_' . md5(json_encode(array_keys($cart))));

        // Перевіряємо, звідки прийшов запит
        $fromHomePage = $request->input('from_home', 0);
        if ($fromHomePage) {
            return Redirect::back()->with('success', 'Товар додано до кошика!');
        }

        return Redirect::route('cart.index')->with('success', 'Товар додано до кошика!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);
        if (isset($cart[$request->id])) {
            $cart[$request->id]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }

        // Очищаємо кеш рекомендацій при оновленні кошика
        Session::forget('cart_recommendations_' . md5(json_encode(array_keys($cart))));

        return Redirect::route('cart.index')->with('success', 'Кошик оновлено.');
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);
        unset($cart[$id]);
        Session::put('cart', $cart);

        // Очищаємо кеш рекомендацій при видаленні з кошика
        Session::forget('cart_recommendations_' . md5(json_encode(array_keys($cart))));

        return Redirect::route('cart.index')->with('success', 'Товар видалено з кошика.');
    }

    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return Redirect::route('cart.index')->with('error', 'Кошик порожній.');
        }

        $user = auth()->user();
        $total = 0;
        $order = Order::create(['user_id' => $user->id, 'total' => 0, 'status' => 'pending']);

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $order->products()->attach($product->id, ['quantity' => $item['quantity']]);
                $total += $product->price * $item['quantity'];
            }
        }

        $order->update(['total' => $total]);
        Session::forget('cart');

        // Передаємо дані для опитування
        Session::put('post_checkout_survey', [
            'order_id' => $order->id,
            'products' => $order->products->pluck('id')->toArray(),
        ]);

        return Redirect::route('cart.survey');
    }

    public function survey()
    {
        $surveyData = Session::get('post_checkout_survey');
        if (!$surveyData) {
            return Redirect::route('cart.index')->with('error', 'Опитування недоступне.');
        }

        $products = Product::whereIn('id', $surveyData['products'])->get();
        return View::make('cart.survey', ['products' => $products, 'order_id' => $surveyData['order_id']]);
    }

    public function submitSurvey(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $feedbackData = $request->input('feedback', []);
        $userId = auth()->id();

        foreach ($feedbackData as $productId => $data) {
            $request->validate([
                "feedback.$productId.is_useful" => 'required|boolean',
                "feedback.$productId.product_id" => 'exists:products,id',
            ]);

            RecommendationFeedback::updateOrCreate(
                [
                    'order_id' => $request->order_id,
                    'product_id' => $productId,
                    'user_id' => $userId,
                ],
                [
                    'is_useful' => $data['is_useful'],
                ]
            );
        }

        Session::forget('post_checkout_survey');
        return Redirect::route('cart.index')->with('success', 'Дякуємо за відгук!');
    }
}
