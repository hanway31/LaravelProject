@extends('admin/layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="h2 fw-bold text-primary">Редагувати користувача #{{ $user->id }}</h1>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Оновлення користувача</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Ім'я</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Новий пароль (залиште порожнім, щоб не змінювати)</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Підтвердження пароля</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                            <label for="is_admin" class="form-check-label">Адміністратор</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Оновити</button>
                    <a href="{{ route('admin.users') }}" class="btn btn-secondary">Скасувати</a>
                </form>
            </div>
        </div>
    </div>
@endsection
