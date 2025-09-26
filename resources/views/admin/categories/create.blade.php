@extends('admin/layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="h2 fw-bold text-primary">Створити категорію</h1>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Нова категорія</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Назва</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Створити</button>
                    <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Скасувати</a>
                </form>
            </div>
        </div>
    </div>
@endsection
