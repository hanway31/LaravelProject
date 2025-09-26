@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #f5f5f5;
        }

        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            height: auto;
            object-fit: cover;
            background-color: #e0f2fe;
        }

        .product-placeholder {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e0f2fe;
            color: #1e3a8a;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .category-sidebar {
            background-color: #333333;
            border-radius: 12px;
            color: #ffffff;
        }

        .category-sidebar a {
            text-decoration: none;
            color: #ffffff;
        }

        .category-sidebar a.fw-bold {
            color: #1e3a8a;
        }

        .section-header {
            background-image: none;
            background-color: #e0f2fe;
            padding: 2rem;
            border-radius: 1rem;
        }

        .section-products {
            background: #ffffff;
            padding: 2rem;
            border-radius: 1rem;
        }

        .section-recommendations {
            background-image: none;
            background-color: #e0f2fe;
            padding: 2rem;
            border-radius: 1rem;
        }

        .btn-warning {
            background-color: #f97316;
            border-color: #f97316;
            color: #ffffff;
        }

        .btn-warning:hover {
            background-color: #ea580c;
            border-color: #ea580c;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #f97316;
            border-color: #f97316;
            color: #ffffff;
        }

        .btn-secondary:hover {
            background-color: #ea580c;
            border-color: #ea580c;
            color: #ffffff;
        }

        .btn-orange {
            background-color: #f5a623;
            border-color: #f5a623;
            color: #fff;
            font-size: 0.8rem;
            padding: 0.2rem 0.4rem;
            transition: background-color 0.3s ease;
        }

        .btn-orange:hover {
            background-color: #e6951e;
            border-color: #e6951e;
            color: #fff;
        }

        .text-dark {
            color: #333333 !important;
        }

        .alert-warning {
            background-color: #e0f2fe;
            color: #333333;
        }

        /* Стилі для пагінації */
        .custom-pagination {
            justify-content: center;
            margin-top: 20px;
        }

        .custom-pagination .pagination .page-item .page-link,
        .custom-pagination .pagination .page-item span.page-link {
            color: #FF7043 !important;
            background-color: #ffffff !important;
            border: 1px solid #FF7043 !important;
            border-radius: 5px !important;
            margin: 0 5px !important;
            padding: 8px 12px !important;
            transition: all 0.3s ease !important;
        }

        .custom-pagination .pagination .page-item .page-link:hover,
        .custom-pagination .pagination .page-item span.page-link:hover {
            background-color: #F4511E !important;
            color: #ffffff !important;
            border-color: #F4511E !important;
        }

        .custom-pagination .pagination .page-item.active .page-link,
        .custom-pagination .pagination .page-item .active>.page-link,
        .custom-pagination .pagination .page-item .page-link.active,
        .custom-pagination .pagination .page-item.active span.page-link {
            background-color: #FF7043 !important;
            color: #ffffff !important;
            border-color: #FF7043 !important;
            z-index: 3 !important;
        }

        .custom-pagination .pagination .page-item.disabled .page-link,
        .custom-pagination .pagination .page-item.disabled span.page-link {
            color: #cccccc !important;
            background-color: #ffffff !important;
            border-color: #cccccc !important;
            cursor: not-allowed !important;
        }

        /* Приховуємо текст "Showing 1 to 10 of 19 results" */
        .custom-pagination .d-none.flex-sm-fill.d-sm-flex.align-items-sm-center.justify-content-sm-between > div:first-child {
            display: none !important;
        }

        /* Стилі для глобального сповіщення зверху */
        .global-notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #28a745;
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            font-size: 0.9rem;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.5s ease, visibility 0s linear 0.5s;
        }

        .global-notification.show {
            opacity: 1;
            visibility: visible;
            animation: fadeOut 3s forwards;
        }

        @keyframes fadeOut {
            0% { opacity: 1; }
            90% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }
    </style>

    <div class="container my-4">
        <!-- Глобальне сповіщення зверху -->
        <div class="global-notification {{ session('success') ? 'show' : '' }}" aria-live="polite">
            {{ session('success') ?? '' }}
        </div>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 mb-4">
                <div class="p-3 category-sidebar">
                    <h5 class="fw-bold mb-3">Категорії</h5>
                    <ul class="list-unstyled">
                        <li>
                            <a href="{{ route('home') }}" class="{{ !request('category_id') ? 'fw-bold' : '' }}">
                                Всі категорії
                            </a>
                        </li>
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('home', ['category_id' => $category->id]) }}"
                                   class="{{ request('category_id') == $category->id ? 'fw-bold' : '' }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9">
                <div class="section-header mb-4">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Пошук за назвою..."
                               value="{{ request('search') }}">
                        <button class="btn btn-warning text-dark">Пошук</button>
                        <button type="button" class="btn btn-warning text-dark" data-bs-toggle="modal"
                                data-bs-target="#filterModal">Фільтри
                        </button>
                    </form>
                </div>

                <div class="section-products mb-4">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                        @forelse($products as $product)
                            <div class="col fade-in">
                                <div class="card product-card h-100" style="transform: none">
                                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                        @if ($product->primaryImage())
                                            <img src="{{ Storage::url($product->primaryImage()->image_path) }}" style="height: 284px; width: 284px; object-fit: contain; background-color: white" class="card-img-top" alt="{{ $product->name }}">
                                        @else
                                            <div class="product-placeholder">
                                                Зображення відсутнє
                                            </div>
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $product->name }}</h6>
                                            <p class="card-text text-muted">{{ $product->category->name }}</p>
                                            <b>₴{{ number_format($product->price, 2) }}</b>
                                        </div>
                                    </a>
                                    <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2">
                                        <!-- Форма для "Додати в кошик" -->
                                        <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="from_home" value="1">
                                            <input type="number" name="quantity" value="1" min="1" class="form-control w-25" style="height: 30px; padding: 0.2rem;">
                                            <button type="submit" class="btn btn-orange text-dark" {{ !$product->is_active ? 'disabled' : '' }}>
                                                Додати до кошика
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning text-center">Продуктів не знайдено.</div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-4 custom-pagination">
                    {{ $products->appends(request()->query())->links() }}
                </div>

{{--                <!-- Recommendations -->--}}
{{--                @if (request('category_id'))--}}
{{--                    <div class="section-recommendations mt-5">--}}
{{--                        <h5 class="mb-3">Рекомендовані товари</h5>--}}
{{--                        <div id="recommendedCarousel" class="carousel slide" data-bs-ride="carousel">--}}
{{--                            <div class="carousel-inner" id="recommendedCarouselInner">--}}
{{--                                <!-- Items added dynamically -->--}}
{{--                            </div>--}}
{{--                            <button class="carousel-control-prev" type="button" data-bs-target="#recommendedCarousel" data-bs-slide="prev">--}}
{{--                                <span class="carousel-control-prev-icon"></span>--}}
{{--                            </button>--}}
{{--                            <button class="carousel-control-next" type="button" data-bs-target="#recommendedCarousel" data-bs-slide="next">--}}
{{--                                <span class="carousel-control-next-icon"></span>--}}
{{--                            </button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endif--}}
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">Фільтри</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('home') }}" method="GET">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Категорія</label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">Всі категорії</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="price_min" class="form-label">Мінімальна ціна</label>
                            <input type="number" name="price_min" id="price_min" class="form-control"
                                   value="{{ request('price_min') }}" step="0.01">
                        </div>
                        <div class="mb-3">
                            <label for="price_max" class="form-label">Максимальна ціна</label>
                            <input type="number" name="price_max" id="price_max" class="form-control"
                                   value="{{ request('price_max') }}" step="0.01">
                        </div>
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-warning text-dark">Застосувати</button>
                        <a href="{{ route('home') }}" class="btn btn-secondary text-dark">Скинути</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Рекомендації (залишаємо без змін)
            @if (request('category_id'))
            fetch('{{ route('api.recommendations') }}?category_id={{ request('category_id') }}')
                .then(response => response.json())
                .then(products => {
                    const inner = document.getElementById('recommendedCarouselInner');
                    inner.innerHTML = '';
                    if (products.length === 0) {
                        inner.innerHTML = '<div class="carousel-item active text-center p-5">Рекомендацій немає.</div>';
                        return;
                    }
                    products.forEach((product, index) => {
                        inner.innerHTML += `
                            <div class="carousel-item ${index === 0 ? 'active' : ''}">
                                <div class="card mx-auto" style="width: 18rem;">
                                    <img src="/storage/${product.primary_image || 'placeholder.jpg'}" class="card-img-top" alt="${product.name}">
                                    <div class="card-body">
                                        <h6 class="card-title">${product.name}</h6>
                                        <p class="card-text">₴${parseFloat(product.price).toFixed(2)}</p>
                                        <a href="/products/${product.id}" class="btn btn-warning btn-sm">Детальніше</a>
                                    </div>
                                </div>
                            </div>`;
                    });
                });
            @endif
        });
    </script>
@endsection
