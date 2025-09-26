<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\Weight;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    protected $fillable = ['name', 'category_id', 'price', 'is_active', 'description', 'views'];
    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function primaryImage()
    {
        $primary = $this->images()->where('is_primary', true)->first();
        if ($primary) {
            Log::info('Primary image found', ['product_id' => $this->id, 'image_path' => $primary->image_path]);
            return $primary;
        }

        $firstImage = $this->images()->first();
        if ($firstImage) {
            Log::info('First image found as fallback', ['product_id' => $this->id, 'image_path' => $firstImage->image_path]);
            return $firstImage;
        }

        Log::warning('No images found for product', ['product_id' => $this->id]);
        return null;
    }

    public function userViews()
    {
        return $this->hasMany(UserView::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(RecommendationFeedback::class, 'product_id');
    }

    public function getUsefulFeedbackCount()
    {
        return $this->feedbacks()->where('is_useful', true)->count();
    }

    public static function hasEnoughTopProducts()
    {
        $oneMonthAgo = now()->subMonth();
        return self::select('products.*')
                ->selectSub(function ($query) {
                    $query->selectRaw('COALESCE(COUNT(*), 0)')
                        ->from('recommendation_feedback')
                        ->whereColumn('recommendation_feedback.product_id', 'products.id')
                        ->where('is_useful', true);
                }, 'useful_feedback_count')
                ->where('is_active', true)
                ->having('useful_feedback_count', '>=', 5)
                ->where('updated_at', '>=', $oneMonthAgo)
                ->count() >= 10;
    }

    public static function getRecommendations($product)
    {
        try {
            if (!$product || !$product->category_id) {
                Log::warning('Invalid product or category_id for recommendations', ['product_id' => $product->id ?? null]);
                return [
                    'title' => 'Рекомендовані продукти',
                    'products' => collect([]),
                    'show_feedback_buttons' => false,
                ];
            }

            $oneMonthAgo = now()->subMonth();
            $sessionKey = 'recommended_products_' . $product->id;
            $previouslyRecommended = Session::get($sessionKey, []);

            // Отримуємо ваги з бази даних
            $weights = Weight::pluck('weight', 'factor')->toArray();
            $categoryWeight = $weights['category'] ?? 0.3;
            $priceWeight = $weights['price'] ?? 0.3;
            $popularityWeight = $weights['popularity'] ?? 0.3;
            $historyWeight = $weights['history'] ?? 0.3;

            // Отримуємо всі потенційні продукти
            $allProducts = self::with('category')
                ->where('is_active', true)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $previouslyRecommended)
                ->get();

            // Оцінюємо продукти на основі ваг
            $scoredProducts = $allProducts->map(function ($item) use ($product, $categoryWeight, $priceWeight, $popularityWeight, $historyWeight) {
                $score = 0;

                // Фактор категорії
                if ($item->category_id == $product->category_id) {
                    $score += 10 * $categoryWeight;
                }

                // Фактор ціни
                $priceDifference = abs($item->price - $product->price);
                $priceScore = max(0, 10 - $priceDifference / 100); // Наприклад, максимум 10 балів
                $score += $priceScore * $priceWeight;

                // Фактор популярності
                $popularityScore = $item->views / 100; // 1 бал за кожні 100 переглядів
                $score += $popularityScore * $popularityWeight;

                // Фактор історії
                $userView = Auth::check() ? UserView::where('user_id', Auth::id())->where('product_id', $item->id)->exists() : false;
                if ($userView) {
                    $score += 5 * $historyWeight;
                }

                // Додаємо бонус за позитивні відгуки
                $feedbackScore = $item->getUsefulFeedbackCount();
                if ($feedbackScore >= 10) {
                    $score += $feedbackScore * 2; // Бонус за статус "Best Seller"
                }

                $item->recommendation_score = $score;
                $item->is_hot = $feedbackScore >= 10;
                return $item;
            });

            // Сортуємо продукти за оцінкою
            $recommendedProducts = $scoredProducts->sortByDesc('recommendation_score')->take(5);

            Session::put($sessionKey, array_merge($previouslyRecommended, $recommendedProducts->pluck('id')->toArray()));
            Log::info('Final recommended products', ['count' => $recommendedProducts->count(), 'products' => $recommendedProducts->pluck('id')->toArray()]);

            return [
                'title' => 'Рекомендовані продукти',
                'products' => $recommendedProducts,
                'show_feedback_buttons' => !self::hasEnoughTopProducts(),
            ];
        } catch (\Exception $e) {
            Log::error('Error in getRecommendations', [
                'product_id' => $product->id ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return [
                'title' => 'Рекомендовані продукти',
                'products' => collect([]),
                'show_feedback_buttons' => false,
            ];
        }
    }
}
