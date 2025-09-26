<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RecommendationFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function feedback(Request $request)
    {
        try {
            Log::info('Feedback request received', [
                'data' => $request->all(),
                'headers' => $request->headers->all(),
            ]);

            $request->validate([
                'product_id' => 'required|integer|exists:products,id',
                'is_useful' => 'required|boolean',
            ]);

            $product = Product::findOrFail($request->product_id);

            // Перевірка, чи користувач авторизований
            if (!Auth::check()) {
                return response()->json(['success' => false, 'error' => 'Потрібно увійти в систему, щоб залишити відгук'], 401);
            }

            $userId = Auth::id();
            $existingFeedback = RecommendationFeedback::where('product_id', $product->id)
                ->where('user_id', $userId)
                ->first();

            // Якщо відгук вже існує, оновлюємо його
            if ($existingFeedback) {
                $existingFeedback->update(['is_useful' => $request->is_useful]);
                Log::info('Feedback updated', ['feedback_id' => $existingFeedback->id]);
            } else {
                // Створюємо новий запис
                $feedback = RecommendationFeedback::create([
                    'product_id' => $product->id,
                    'is_useful' => $request->is_useful,
                    'user_id' => $userId,
                ]);
                Log::info('Feedback saved successfully', ['feedback_id' => $feedback->id]);
            }

            $product->touch();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error saving feedback', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
