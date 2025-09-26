@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4">Кошик</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($cart->isEmpty())
            <p>Ваш кошик порожній.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Повернутися до покупок</a>
        @else
            <div class="card shadow-sm" style="transform: none">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                        <tr>
                            <th>Зображення</th>
                            <th>Назва</th>
                            <th>Ціна</th>
                            <th>Кількість</th>
                            <th>Підсумок</th>
                            <th>Дії</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($cart as $id => $item)
                            <tr>
                                <td>
                                    @if ($item['product']->primaryImage())
                                        <img src="{{ Storage::url($item['product']->primaryImage()->image_path) }}" alt="{{ $item['product']->name }}"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <img src="{{ asset('images/placeholder.png') }}" alt="Placeholder">
                                    @endif
                                </td>
                                <td>{{ $item['product']->name }}</td>
                                <td>₴{{ number_format($item['product']->price, 2) }}</td>
                                <td>
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control d-inline-block"
                                               style="width: 80px;">
                                        <button type="submit" class="btn btn-secondary btn-sm">Оновити</button>
                                    </form>
                                </td>
                                <td>₴{{ number_format($item['product']->price * $item['quantity'], 2) }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <h5>Загальна сума: ₴{{ number_format($cart->sum(fn($item) => $item['product']->price * $item['quantity']), 2) }}</h5>
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Оформити замовлення</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm mt-4" style="transform: none">
                <div class="section-recommendations mt-5" >
                    <h5 class="mb-3">Додайте до замовлення</h5>
                    <div id="recommendedSlider" >
                        @if (!empty($recommendation['products']) && $recommendation['products']->isNotEmpty())
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    @foreach ($recommendation['products'] as $recommendedProduct)
                                        <div class="swiper-slide">
                                            <a href="{{ route('products.show', $recommendedProduct) }}" class="card h-100 border-0 shadow-sm position-relative" style="transform: none">
                                                <div class="card-img-top position-relative" style="height: 200px; overflow: hidden;">
                                                    @if ($recommendedProduct->is_hot)
                                                        <span class="best-seller-label">Best Seller</span>
                                                    @endif
                                                    @if ($recommendedProduct->primaryImage())
                                                        <img src="{{ Storage::url($recommendedProduct->primaryImage()->image_path) }}"
                                                             class="img-fluid w-100 h-100"
                                                             alt="{{ $recommendedProduct->name }}"
                                                             style="object-fit: contain;">
                                                    @else
                                                        <img src="{{ asset('images/placeholder.png') }}"
                                                             class="img-fluid w-100 h-100"
                                                             alt="Placeholder"
                                                             style="object-fit: contain;">
                                                    @endif
                                                </div>
                                                <div class="card-body text-center">
                                                    <h6 class="card-title mb-2">{{ $recommendedProduct->name }}</h6>
                                                    <p class="card-text text-muted mb-1">₴{{ number_format($recommendedProduct->price, 2) }}</p>
                                                    <p class="card-text text-muted mb-0">{{ $recommendedProduct->category->name ?? 'Без категорії' }}</p>
                                                </div>
                                                <div class="card-footer text-center">
                                                    <form action="{{ route('cart.add', $recommendedProduct) }}" method="POST">
                                                        @csrf
                                                        <input type="number" name="quantity" value="1" min="1" class="form-control d-inline-block w-auto" style="width: 60px;">
                                                        <button type="submit" class="btn btn-primary btn-sm mt-2">Додати</button>
                                                    </form>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-pagination"></div>
                            </div>
                        @else
                            <div class="text-center p-4">Рекомендацій немає або сталася помилка при завантаженні.</div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
        <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Ініціалізація Swiper, якщо є рекомендації
                if (document.querySelector('.mySwiper')) {
                    new Swiper('.mySwiper', {
                        slidesPerView: 1,
                        spaceBetween: 20,
                        loop: false,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        breakpoints: {
                            640: { slidesPerView: 2 },
                            768: { slidesPerView: 3 },
                            1024: { slidesPerView: 4 },
                        },
                    });
                }
            });
        </script>

        <style>
            .product-images-block {
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            .product-details-block {
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            .recommendations-block {
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            .swiper {
                width: 100%;
                margin-top: 20px;
                position: relative;
            }

            .swiper-button-next,
            .swiper-button-prev {
                color: #f5a623;
                transform: translateY(-50%);
                width: 50px;
                height: 50px;
                background-color: rgba(245, 166, 35, 0.7);
                border-radius: 50%;
                transition: opacity 0.3s ease;
            }

            .swiper-button-next:hover,
            .swiper-button-prev:hover {
                opacity: 0.7;
            }

            .swiper-button-next {
                right: -60px;
            }

            .swiper-button-prev {
                left: -60px;
            }

            .swiper-pagination-bullet {
                background: #ccc;
            }

            .swiper-pagination-bullet-active {
                background: #f5a623;
            }

            .best-seller-label {
                position: absolute;
                top: 10px;
                left: 10px;
                background-color: #ff4444;
                color: #fff;
                padding: 5px 10px;
                border-radius: 5px;
                font-size: 0.9rem;
                font-weight: bold;
                z-index: 10;
            }

            .btn-primary {
                background-color: #f5a623;
                border-color: #f5a623;
            }

            .btn-primary:hover {
                background-color: #e6951e;
                border-color: #e6951e;
            }
        </style>
    </div>
@endsection
