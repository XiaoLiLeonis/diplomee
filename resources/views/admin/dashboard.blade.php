@extends('admin.layout')
@section('title', 'Админ-панель')
@section('admin')
<h1>Панель управления</h1>
<div class="stats-grid">
    <div class="stat-card"><span>Заказы</span><strong>{{ $ordersCount }}</strong></div>
    <div class="stat-card"><span>Новые</span><strong>{{ $newOrdersCount }}</strong></div>
    <div class="stat-card"><span>Товары</span><strong>{{ $productsCount }}</strong></div>
    <div class="stat-card"><span>Пользователи</span><strong>{{ $usersCount }}</strong></div>
    <div class="stat-card danger"><span>Ошибки обмена</span><strong>{{ $failedLogsCount }}</strong></div>
</div>
<h2>Последние заказы</h2>
@include('admin.orders.partials.table', ['orders' => $latestOrders])
@endsection
