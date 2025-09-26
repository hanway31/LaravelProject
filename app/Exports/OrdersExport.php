<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Order::with(['user', 'products'])->get()->map(function ($order) {
            return [
                'ID' => $order->id,
                'Користувач' => $order->user->name,
                'Загальна сума' => $order->total,
                'Продукти' => $order->products->map(fn ($product) => $product->name . ' (x' . $product->pivot->quantity . ')')->implode(', '),
                'Дата' => $order->created_at->format('d.m.Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Користувач', 'Загальна сума', 'Продукти', 'Дата'];
    }
}
