@extends('layouts.app')
@section('content')
<div class="admin-shell">
    <aside class="admin-sidebar">
        <h3>Админ-панель</h3>
        <a href="{{ route('admin.dashboard') }}">Главная</a>
        <a href="{{ route('admin.products.index') }}">Товары</a>
        <a href="{{ route('admin.categories.index') }}">Категории</a>
        <a href="{{ route('admin.orders.index') }}">Заказы</a>
        <a href="{{ route('admin.integration.index') }}">Интеграция</a>
    </aside>
    <section class="admin-content">
        @yield('admin')
    </section>
</div>
@endsection
