@extends('admin/layouts.app')

@section('content')
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Оновлення замовлення #{{ $order->id }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Користувач</label>
                        <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Статус</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Очікує</option>
                            <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Завершено</option>
                            <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Скасовано</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Продукти</label>
                        <div id="products-container">
                            @foreach ($order->products as $index => $product)
                                <div class="row mb-2 product-row">
                                    <div class="col-md-5">
                                        <select name="products[{{ $index }}][id]" class="form-control @error('products.' . $index . '.id') is-invalid @enderror">
                                            @foreach ($products as $prod)
                                                <option value="{{ $prod->id }}" {{ $prod->id == $product->id ? 'selected' : '' }}>
                                                    {{ $prod->name }} (Категорія: {{ $prod->category->name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('products.' . $index . '.id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-5">
                                        <input type="number" name="products[{{ $index }}][quantity]" class="form-control @error('products.' . $index . '.quantity') is-invalid @enderror" value="{{ old('products.' . $index . '.quantity', $product->pivot->quantity) }}" min="1">
                                        @error('products.' . $index . '.quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-product">Видалити</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-secondary mt-2" id="add-product">Додати продукт</button>
                    </div>

                    <button type="submit" class="btn btn-primary">Оновити</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Скасувати</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        console.log('Script loaded'); // Додаємо для перевірки
        document.addEventListener('DOMContentLoaded', function () {
            console.log('DOM fully loaded');
            const addButton = document.getElementById('add-product');
            if (addButton) {
                console.log('Add button found');
                addButton.addEventListener('click', function () {
                    console.log('Add button clicked');
                    const container = document.getElementById('products-container');
                    if (container) {
                        console.log('Container found');
                        const index = container.children.length;
                        const html = `
                            <div class="row mb-2 product-row">
                                <div class="col-md-5">
                                    <select name="products[${index}][id]" class="form-control">
                                        @foreach ($products as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->name }} (Категорія: {{ $prod->category->name }})</option>
                                        @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="number" name="products[${index}][quantity]" class="form-control" value="1" min="1">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger remove-product">Видалити</button>
                                </div>
                            </div>
                        `;
                        container.insertAdjacentHTML('beforeend', html);
                    } else {
                        console.error('Container #products-container not found');
                    }
                });
            } else {
                console.error('Button #add-product not found');
            }

            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-product')) {
                    console.log('Remove button clicked');
                    e.target.closest('.product-row').remove();
                }
            });
        });
    </script>
@endsection
