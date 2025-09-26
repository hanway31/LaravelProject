<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Категорію створено успішно.');
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $category->update([
                'name' => $request->name,
            ]);

            return redirect()->route('admin.categories.index')->with('success', 'Категорію оновлено успішно.');
        } catch (\Exception $e) {
            Log::error('Помилка при оновленні категорії: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Не вдалося оновити категорію. Спробуйте ще раз.'])->withInput();
        }
    }

    public function destroy(Category $category)
    {
        try {
            if ($category->products()->count() > 0) {
                return redirect()->route('admin.categories.index')->with('error', 'Неможливо видалити категорію, до якої прив’язані продукти.');
            }

            $category->delete();
            return redirect()->route('admin.categories.index')->with('success', 'Категорію видалено успішно.');
        } catch (\Exception $e) {
            Log::error('Помилка при видаленні категорії: ' . $e->getMessage());
            return redirect()->route('admin.categories.index')->with('error', 'Не вдалося видалити категорію. Спробуйте ще раз.');
        }
    }
}
