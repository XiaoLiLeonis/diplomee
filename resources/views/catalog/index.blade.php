@extends('layouts.app')
@section('title', 'Каталог товаров')
@section('content')
<div class="section-head">
    <h1>Каталог товаров</h1>
    <p>Фильтрация по категории, цене, объёму, стране происхождения и наличию.</p>
</div>

<form class="filters" method="GET">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Поиск по названию">
    <select name="category">
        <option value="">Все категории</option>
        @foreach($categories as $category)
            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
        @endforeach
    </select>
    <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Цена от">
    <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Цена до">
    <select name="country">
        <option value="">Любая страна</option>
        @foreach($countries as $country)
            <option value="{{ $country }}" @selected(request('country') === $country)>{{ $country }}</option>
        @endforeach
    </select>
    <select name="sort">
        <option value="">Сначала новые</option>
        <option value="price_asc" @selected(request('sort') === 'price_asc')>Цена по возрастанию</option>
        <option value="price_desc" @selected(request('sort') === 'price_desc')>Цена по убыванию</option>
        <option value="name" @selected(request('sort') === 'name')>По названию</option>
    </select>
    <label class="checkbox"><input type="checkbox" name="available" value="1" @checked(request('available'))> В наличии</label>
    <button class="btn">Показать</button>
    <a class="btn secondary" href="{{ route('catalog.index') }}">Сбросить</a>
</form>

<div class="cards-grid">
    @forelse($products as $product)
        @include('catalog.partials.product-card', ['product' => $product])
    @empty
        <p>Товары не найдены.</p>
    @endforelse
</div>

<div class="pagination">{{ $products->links() }}</div>
@endsection
