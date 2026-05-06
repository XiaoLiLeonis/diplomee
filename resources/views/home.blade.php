@extends('layouts.app')
@section('title', 'Интернет-магазин эфирных масел')
@section('content')
<section class="hero">
    <div>
        <p class="eyebrow">Эфирные масла и ароматерапия</p>
        <h1>Интернет-магазин натуральных масел</h1>
        <a href="{{ route('catalog.index') }}" class="btn">Перейти в каталог</a>
    </div>
    <div class="hero-card">
        <h3>Что реализовано</h3>
        <ul>
        <li>Высокое качество продукции</li>
        <li>Прозрачная ценовая политика</li>
        <li>Гибкость в заказах</li>
        <li>Скорость доставки</li>
        <li>Поддержка 24/7</li>
    </ul>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2>Категории</h2>
        <a href="{{ route('catalog.index') }}">Все товары</a>
    </div>
    <div class="cards-grid three">
        @foreach($categories as $category)
            <a class="category-card" href="{{ route('catalog.index', ['category' => $category->slug]) }}">
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->description }}</p>
                <span>{{ $category->products_count }} товаров</span>
            </a>
        @endforeach
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2>Популярные товары</h2>
    </div>
    <div class="cards-grid">
        @foreach($products as $product)
            @include('catalog.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endsection
