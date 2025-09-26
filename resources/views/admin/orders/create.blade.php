@extends('admin/layouts.app')


@section('content')
    <div class="container py-4">
        <h1>Створити замовлення</h1>
        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="user_id" class="form-label">Користувач</label>
                <select name="user_id" id="user_id" class="form-control" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Категорія</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Виберіть категорію</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="products" class="form-label">Продукти</label>
                <select name="products[][id]" id="products" class="form-control select2" multiple required></select>
            </div>
            <div id="quantity-fields"></div>
            <button type="submit" class="btn btn-primary">Створити</button>
        </form>
    </div>
    <script>
        $(document).ready(function () {
            $('#category_id').select2();
            $('#products').select2({
                ajax: {
                    url: function () {
                        const categoryId = $('#category_id').val();
                        return categoryId ? '{{ url('/api/products/by-category') }}/' + categoryId : null;
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    },
                    cache: true
                },
                placeholder: 'Виберіть продукти',
                minimumInputLength: 0
            });

            $('#category_id').on('change', function () {
                $('#products').val(null).trigger('change');
            });

            $('#products').on('change', function () {
                const selected = $(this).val() || [];
                const quantityFields = $('#quantity-fields');
                quantityFields.empty();

                selected.forEach(function (productId) {
                    quantityFields.append(`
                    <div class="mb-3">
                        <label for="quantity_${productId}" class="form-label">Кількість для продукту ID ${productId}</label>
                        <input type="number" name="products[${productId}][quantity]" id="quantity_${productId}" class="form-control" value="1" min="1" required>
                    </div>
                `);
                });
            });
        });
    </script>
@endsection
