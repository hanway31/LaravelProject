@php
    $isAdminPage = request()->is('admin*') || request()->is('dashboard*');
@endphp
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"> <!-- Додано підключення app.css -->
    <style>
        body {
            background-color: #fffaf2;
            font-family: 'Arial', sans-serif;
            color: #333;
        }

        .navbar {
            background-color: #f39c12;
        }

        .navbar-brand {
            color: #000000 !important;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-item .nav-link {
            color: #000000 !important;
            font-weight: 500;
        }

        .navbar-nav .nav-item .nav-link:hover {
            color: #8B4513 !important;
        }

        .navbar-toggler-icon {
            background-color: #000000;
        }

        .dropdown-menu {
            background-color: #f39c12;
            border-radius: 8px;
        }

        .dropdown-item {
            color: #000000;
        }

        .dropdown-item:hover {
            background-color: #FF4500;
        }

        .btn-warning {
            background-color: #e67e22;
            border-color: #e67e22;
        }

        .btn-warning:hover {
            background-color: #d35400;
            border-color: #d35400;
        }

        .card {
            border-radius: 12px;
            background-color: #fff5e6;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .footer {
            background-color: #f39c12;
            color: #fff;
            padding: 2rem 0;
            text-align: center;
            font-size: 0.9rem;
        }

        .footer a {
            color: #fff;
            text-decoration: none;
        }

        .footer a:hover {
            color: #ffd700;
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

        .category-sidebar {
            background-color: #ffe5b4;
            border-radius: 12px;
        }

        .category-sidebar a {
            text-decoration: none;
            color: #a85d00;
        }

        .category-sidebar a.fw-bold {
            color: #d35400;
        }

        .section-header {
            background-image: url('https://www.transparenttextures.com/patterns/wood-pattern.png');
            background-repeat: repeat;
            padding: 2rem;
            border-radius: 1rem;
        }

        .section-products {
            background: linear-gradient(180deg, #fffaf0, #fff1d0);
            padding: 2rem;
            border-radius: 1rem;
        }

        .section-recommendations {
            background-image: url('https://www.transparenttextures.com/patterns/cream-paper.png');
            padding: 2rem;
            border-radius: 1rem;
        }
    </style>
    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>

<body>
<div id="app">
    <nav class="navbar navbar-expand-md navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Кошик</a></li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Увійти</a></li>
                        @if (Route::has('register'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Реєстрація</a></li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if (Auth::user()->is_admin)
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Адмін-панель</a></li>
                                @else

                                @endif
                                <li><a class="dropdown-item" href="{{ route('user.cabinet') }}">Кабінет</a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Вийти</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>
</div>
<footer class="footer">
    <p>&copy; {{ date('Y') }} My Store. Всі права захищено.</p>
    <p><a href="#">Політика конфіденційності</a> | <a href="#">Умови користування</a></p>
</footer>
</body>
</html>
