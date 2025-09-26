@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1>Особистий кабінет</h1>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card shadow-sm"  style="transform: none">
            <div class="card-header text-white" style="background-color: #f39c12">
                <h5 class="mb-0">Зміна пароля</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('user.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Поточний пароль</label>
                        <input type="password" name="current_password" id="current_password" class="form-control" required>
                        @error('current_password')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Новий пароль</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Підтвердження пароля</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn" style="background-color: #f39c12; color: #FFFFFF">Оновити пароль</button>
                </form>
            </div>
        </div>
    </div>
@endsection
