<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.orders.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:Новий,В обробці,Завершено,Скасовано',
        ]);

        Order::create([
            'user_id' => $request->user_id ?: null,
            'total' => $request->total,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Замовлення створено успішно.');
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $users = User::all();
        return view('admin.orders.edit', compact('order', 'users'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:Новий,В обробці,Завершено,Скасовано',
        ]);

        $order->update([
            'user_id' => $request->user_id ?: null,
            'total' => $request->total,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Замовлення оновлено успішно.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Замовлення видалено успішно.');
    }

    public function export()
    {
        return Excel::download(new OrdersExport, 'orders_' . now()->format('Y-m-d') . '.xlsx');
    }
}
