@extends('admin/layouts.app')

@section('content')
    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Навігація -->
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">Керувати замовленнями</a>
            <a href="{{ route('admin.products') }}" class="btn btn-primary me-2">Керувати продуктами</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-primary me-2">Керувати категоріями</a>
            <a href="{{ route('admin.users') }}" class="btn btn-primary me-2">Керувати користувачами</a>
{{--            <a href="{{ route('admin.recommendation-rules.index') }}" class="btn btn-primary me-2">Керувати правилами рекомендацій</a>--}}
        </div>

        <!-- Статистика -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Статистика</h5>
            </div>
            <div class="card-body">
                <p>Кількість замовлень: <strong>{{ $ordersCount }}</strong></p>
                <p>Загальна сума замовлень: <strong>₴{{ number_format($totalSpent, 2) }}</strong></p>
            </div>
        </div>
        <a href="{{ route('admin.orders.export') }}" class="btn btn-success" style="margin-bottom: 20px;">Експорт замовлень (Excel)</a>
        <!-- Список замовлень -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Усі замовлення</h5>
            </div>
            <div class="card-body">
                @if ($orders->isEmpty())
                    <p class="text-muted">Замовлень ще немає.</p>
                @else
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Користувач</th>
                            <th>Сума (₴)</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Дії</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->user ? $order->user->name : 'Гість' }}</td>
                                <td>₴{{ number_format($order->total, 2) }}</td>
                                <td>{{ $order->status }}</td>
                                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-primary">Редагувати</a>
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Видалити замовлення?')">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
