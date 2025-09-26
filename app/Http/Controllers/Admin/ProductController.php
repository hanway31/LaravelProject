<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'назва' => 'required|string|max:255',
            'опис' => 'nullable|string',
            'зображення.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ціна' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $images = [];
        if ($request->hasFile('зображення')) {
            foreach ($request->file('зображення') as $image) {
                if (count($images) < 10) {
                    $path = $image->store('images', 'public');
                    $images[] = $path;
                }
            }
        }

        Product::create([
            'name' => $request->назва,
            'description' => $request->опис,
            'images' => $images,
            'price' => $request->ціна,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Продукт створено успішно.');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'назва' => 'required|string|max:255',
            'опис' => 'nullable|string',
            'зображення.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ціна' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $images = $product->images ?? [];
        if ($request->hasFile('зображення')) {
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
            }
            $images = [];
            foreach ($request->file('зображення') as $image) {
                if (count($images) < 10) {
                    $path = $image->store('images', 'public');
                    $images[] = $path;
                }
            }
        }

        $product->update([
            'name' => $request->назва,
            'description' => $request->опис,
            'images' => $images,
            'price' => $request->ціна,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Продукт оновлено успішно.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Продукт видалено успішно.');
    }
}
