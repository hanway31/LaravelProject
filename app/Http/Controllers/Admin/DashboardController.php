<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $categoriesCount = Category::count();
        $recentOrders = Order::orderBy('created_at', 'desc')->take(10)->get();

        return view('admin.dashboard', compact('productsCount', 'categoriesCount', 'recentOrders'));
    }
}
