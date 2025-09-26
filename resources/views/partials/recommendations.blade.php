<div class="swiper mySwiper">
    <div class="swiper-wrapper">
        @foreach ($recommendation['products'] as $recommendedProduct)
            <div class="swiper-slide" data-product-id="{{ $recommendedProduct->id }}">
                <!-- Позначка "Best Seller" -->
                @if ($recommendedProduct->getUsefulFeedbackCount()>=3)
                    <span class="best-seller-label">Best Seller</span>
                @endif

                <a href="{{ route('products.show', $recommendedProduct) }}" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm" style="transform: none">
                        <div class="card-img-top position-relative" style="height: 200px; overflow: hidden;">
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
                            <p class="card-text text-muted mb-0">{{ $recommendedProduct->category->name }}</p>
                            <div class="text-center">
                                <form action="{{ route('cart.add', $recommendedProduct) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-orange" {{ !$recommendedProduct->is_active ? 'disabled' : '' }} style="background-color: #f39c12">Додати до кошика</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
</div>
