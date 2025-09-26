@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <!-- Блок для сповіщень -->
        <div id="notification" class="notification" style="display: none; opacity: 0; transition: opacity 0.5s ease;"></div>

        <!-- Блок 1: Зображення та деталі продукту -->
        <div class="row mb-5">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="product-images-block">
                    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @forelse ($product->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ Storage::url($image->image_path) }}" class="d-block w-100" alt="{{ $product->name }}"
                                         style="max-height: 400px; object-fit: contain; border-radius: 8px;">
                                </div>
                            @empty
                                <div class="carousel-item active">
                                    <img src="{{ asset('images/placeholder.png') }}" class="d-block w-100" alt="Placeholder"
                                         style="max-height: 400px; object-fit: contain; border-radius: 8px;">
                                </div>
                            @endforelse
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-details-block">
                    <h1 class="mb-3">{{ $product->name }}</h1>
                    <p class="mb-2"><strong>Категорія:</strong> {{ $product->category->name }}</p>
                    <p class="mb-2"><strong>Ціна:</strong> ₴{{ number_format($product->price, 2) }}</p>
                    <p class="mb-2"><strong>Наявність:</strong> {{ $product->is_active ? 'В наявності' : 'Немає в наявності' }}</p>
                    <p class="mb-4">{{ $product->description }}</p>
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Кількість:</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control w-25">
                        </div>
                        <button type="submit" class="btn btn-orange" {{ !$product->is_active ? 'disabled' : '' }}>
                            Додати до кошика
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Блок 2: Рекомендації -->
        <div class="recommendations-block mt-5">
            @if (!empty($recommendation['products']) && $recommendation['products']->isNotEmpty())
                <h5 class="mb-4">{{ $recommendation['title'] }}</h5>
                <!-- Слайдер рекомендацій -->
                <div id="recommendations-slider">
                    @include('partials.recommendations', ['recommendation' => $recommendation])
                </div>
            @else
                <div class="alert alert-info">
                    Наразі немає рекомендацій.
                </div>
            @endif
        </div>
    </div>

    <!-- Підключення Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <!-- Підключення Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- Ініціалізація Swiper і зворотний зв’язок -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Очищаємо сесію для цього продукту при завантаженні
            fetch('{{ route('clear.session', $product->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }).catch(error => {
                console.error('Error clearing session:', error);
            });

            // Ініціалізація Swiper
            function initializeSwiper() {
                return new Swiper('.mySwiper', {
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

            let swiper = initializeSwiper();

            // Зворотний зв’язок
            function bindFeedbackButtons() {
                document.querySelectorAll('.feedback-btn').forEach(button => {
                    button.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const productId = this.getAttribute('data-product-id');
                        const isUseful = this.getAttribute('data-useful') === 'true';
                        const slide = this.closest('.swiper-slide');
                        const slideProductId = slide.getAttribute('data-product-id');

                        if (slideProductId !== productId) {
                            console.error('Mismatch between button product_id and slide product_id');
                            return;
                        }

                        console.log('Sending feedback:', { product_id: productId, is_useful: isUseful });

                        fetch('{{ route('recommendation.feedback') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ product_id: parseInt(productId), is_useful: isUseful })
                        })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok ' + response.statusText);
                                }
                                return response.json();
                            })
                            .then(data => {
                                console.log('Feedback response:', data);
                                if (data.success) {
                                    const notification = document.getElementById('notification');
                                    notification.textContent = isUseful ? 'Дякуємо, рекомендація позначена як корисна!' : 'Дякуємо, ми врахуємо ваш відгук!';
                                    notification.classList.remove('success', 'warning');
                                    notification.classList.add(isUseful ? 'success' : 'warning');
                                    notification.style.opacity = '0';
                                    notification.style.display = 'block';
                                    setTimeout(() => {
                                        notification.style.opacity = '1';
                                    }, 10);
                                    setTimeout(() => {
                                        notification.style.opacity = '0';
                                        setTimeout(() => {
                                            notification.style.display = 'none';
                                        }, 500);
                                    }, 3000);

                                    if (!isUseful) {
                                        slide.remove(); // Видаляємо слайд, якщо відгук "Не корисно"
                                        swiper.update(); // Оновлюємо Swiper
                                    } else {
                                        fetch('{{ route('products.show', ['product' => $product->id]) }}')
                                            .then(response => response.text())
                                            .then(html => {
                                                const parser = new DOMParser();
                                                const doc = parser.parseFromString(html, 'text/html');
                                                const newRecommendations = doc.querySelector('#recommendations-slider').innerHTML;
                                                document.getElementById('recommendations-slider').innerHTML = newRecommendations;
                                                swiper.destroy();
                                                swiper = initializeSwiper();
                                                bindFeedbackButtons();
                                            });
                                    }
                                } else {
                                    if (data.error.includes('Потрібно увійти в систему')) {
                                        if (confirm('Будь ласка, увійдіть у систему, щоб залишити відгук. Перейти на сторінку входу?')) {
                                            window.location.href = '{{ route('login') }}';
                                        }
                                    } else {
                                        console.error('Server error:', data.error);
                                        alert('Помилка: ' + data.error);
                                    }
                                }
                            })
                            .catch(error => {
                                console.error('Fetch error:', error);
                                alert('Сталася помилка при відправці відгуку: ' + error.message);
                            });
                    });
                });

                document.querySelectorAll('.feedback-buttons').forEach(container => {
                    container.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                    });
                });
            }

            bindFeedbackButtons();
        });
    </script>

    <!-- Стилі -->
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

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: #f5a623;
            border-radius: 50%;
            padding: 20px;
            transition: opacity 0.3s ease;
        }

        .carousel-control-prev:hover .carousel-control-prev-icon,
        .carousel-control-next:hover .carousel-control-next-icon {
            opacity: 0.7;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 10%;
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

        .btn-orange {
            background-color: #f5a623;
            border-color: #f5a623;
            color: #fff;
        }

        .btn-orange:hover {
            background-color: #e6951e;
            border-color: #e6951e;
            color: #fff;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #218838;
            color: #fff;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
            color: #fff;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            z-index: 1000;
            font-size: 1rem;
            color: #fff;
            transition: opacity 0.5s ease;
        }

        .notification.success {
            background-color: #28a745;
        }

        .notification.warning {
            background-color: #dc3545;
        }

        h1 {
            font-size: 2rem;
            color: #333;
        }

        h5 {
            color: #333;
            font-weight: 600;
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
    </style>
@endsection
