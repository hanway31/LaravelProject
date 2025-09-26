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

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">Створити продукт</a>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Продукти</h5>
                </div>
                <table class="table table-hover mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Назва</th>
                        <th>Категорія</th>
                        <th>Ціна</th>
                        <th>Активний</th>
                        <th>Дата</th>
                        <th>Дії</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>₴{{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->is_active ? 'Так' : 'Ні' }}</td>
                            <td>{{ $product->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary">Редагувати</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Видалити продукт?')">Видалити</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Продуктів немає.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
@endsection
