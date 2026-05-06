<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aroma Shop')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="{{ route('home') }}">Aroma<span>Shop</span></a>
        <nav class="main-nav">
            <a href="{{ route('catalog.index') }}">Каталог</a>
            <a href="{{ route('cart.index') }}">Корзина</a>
            @auth
                <a href="{{ route('account.orders') }}">Мои заказы</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Админ-панель</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline-form">
                    @csrf
                    <button type="submit" class="link-button">Выход</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </nav>
    </div>
</header>

<main class="container page">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong>AromaShop</strong>
            <p>Интернет-магазин эфирных масел.</p>
        </div>
        <div>
            <p>+79021415808</p>
            <p>AromaSupport@gmail.com</p>
        </div>
    </div>
</footer>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
