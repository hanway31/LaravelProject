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

        <h1>Замовлення</h1>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary mb-3">Створити замовлення</a>
        <a href="{{ route('admin.orders.export') }}" class="btn btn-success mb-3">Експортувати в Excel</a>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Користувач</th>
                        <th>Загальна сума</th>
                        <th>Статус</th>
                        <th>Дата</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>₴{{ number_format($order->total, 2) }}</td>
                            <td>{{ $order->status }}</td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Замовлень немає.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
