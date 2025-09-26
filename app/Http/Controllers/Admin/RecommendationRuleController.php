<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecommendationRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RecommendationRuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $rules = RecommendationRule::latest()->paginate(10);
        return view('admin.recommendation-rules.index', compact('rules'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.recommendation-rules.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Log::info('Received data for creating recommendation rule', $request->all());
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:recommendation_rules',
                'type' => 'required|in:popular,similar_users',
                'criteria.min_views' => 'nullable|integer|min:0',
                'criteria.min_price' => 'nullable|numeric|min:0',
                'criteria.max_price' => 'nullable|numeric|min:0',
                'criteria.min_days' => 'nullable|integer|min:0',
                'criteria.category_id' => 'nullable|exists:categories,id',
            ]);

            $criteria = [];
            if ($request->filled('criteria.min_views')) {
                $criteria['min_views'] = (int) $request->input('criteria.min_views');
            }
            if ($request->filled('criteria.min_price')) {
                $criteria['min_price'] = (float) $request->input('criteria.min_price');
            }
            if ($request->filled('criteria.max_price')) {
                $criteria['max_price'] = (float) $request->input('criteria.max_price');
            }
            if ($request->filled('criteria.min_days')) {
                $criteria['min_days'] = (int) $request->input('criteria.min_days');
            }
            if ($request->filled('criteria.category_id')) {
                $criteria['category_id'] = (int) $request->input('criteria.category_id');
            }

            $rule = RecommendationRule::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'criteria' => $criteria,
                'is_active' => $request->has('is_active'),
            ]);

            Log::info('Recommendation rule created successfully', ['id' => $rule->id]);
            return redirect()->route('admin.recommendation-rules.index')->with('success', 'Правило рекомендації створено.');
        } catch (\Exception $e) {
            Log::info('Received data for creating recommendation rule', $request->all());
            Log::error('Error creating recommendation rule: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Помилка створення правила: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(RecommendationRule $rule)
    {
        $categories = \App\Models\Category::all();
        return view('admin.recommendation-rules.edit', compact('rule', 'categories'));
    }

    public function update(Request $request, RecommendationRule $rule)
    {
        try {
            Log::info('Starting update of recommendation rule #' . $rule->id);
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:recommendation_rules,name,' . $rule->id,
                'type' => 'required|in:popular,similar_users',
                'criteria.min_views' => 'nullable|integer|min:0',
                'criteria.min_price' => 'nullable|numeric|min:0',
                'criteria.max_price' => 'nullable|numeric|min:0',
                'criteria.min_days' => 'nullable|integer|min:0',
                'criteria.category_id' => 'nullable|exists:categories,id',
            ]);

            $criteria = [];
            if ($request->filled('criteria.min_views')) {
                $criteria['min_views'] = (int) $request->input('criteria.min_views');
            }
            if ($request->filled('criteria.min_price')) {
                $criteria['min_price'] = (float) $request->input('criteria.min_price');
            }
            if ($request->filled('criteria.max_price')) {
                $criteria['max_price'] = (float) $request->input('criteria.max_price');
            }
            if ($request->filled('criteria.min_days')) {
                $criteria['min_days'] = (int) $request->input('criteria.min_days');
            }
            if ($request->filled('criteria.category_id')) {
                $criteria['category_id'] = (int) $request->input('criteria.category_id');
            }

            $rule->update([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'criteria' => $criteria,
                'is_active' => $request->has('is_active'),
            ]);

            Log::info('Recommendation rule #' . $rule->id . ' updated successfully');
            return redirect()->route('admin.recommendation-rules.index')->with('success', 'Правило оновлено.');
        } catch (\Exception $e) {
            Log::error('Error updating recommendation rule #' . $rule->id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Помилка оновлення правила: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(RecommendationRule $rule)
    {
        try {
            $rule->delete();
            Log::info('Recommendation rule #' . $rule->id . ' deleted successfully');
            return redirect()->route('admin.recommendation-rules.index')->with('success', 'Правило видалено.');
        } catch (\Exception $e) {
            Log::error('Error deleting recommendation rule #' . $rule->id . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Помилка видалення правила: ' . $e->getMessage());
        }
    }
}
