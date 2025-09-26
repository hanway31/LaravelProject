@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4">Опитування</h1>
        <p>Дякуємо за ваше замовлення! Будь ласка, оцініть ваші покупки.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('cart.submitSurvey') }}" method="POST">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order_id }}">

            @foreach ($products as $product)
                <div class="card mb-3 shadow-sm" style="transform: none">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">Ціна: ₴{{ number_format($product->price, 2) }}</p>
                        <p class="mb-3"><strong>Вам сподобався товар?</strong></p>
                        <div class="form-check">
                            <input type="radio" name="feedback[{{ $product->id }}][is_useful]" value="1" id="yes_{{ $product->id }}" class="form-check-input" required>
                            <label class="form-check-label" for="yes_{{ $product->id }}">Так</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="feedback[{{ $product->id }}][is_useful]" value="0" id="no_{{ $product->id }}" class="form-check-input" required>
                            <label class="form-check-label" for="no_{{ $product->id }}">Ні</label>
                        </div>
                    </div>
                </div>
            @endforeach

            <button type="submit" class="btn" style="background-color: #f39c12">Надіслати відгук</button>
        </form>
    </div>
@endsection
