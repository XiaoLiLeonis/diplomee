@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="product-detail">
    <div class="detail-image">
        <img src="{{ $product->mainImage() ?: asset('images/products/placeholder.svg') }}" alt="{{ $product->name }}">
    </div>
    <div class="detail-info">
        <p class="muted">{{ $product->category?->name }}</p>
        <h1>{{ $product->name }}</h1>
        @if($product->botanical_name)<p class="latin">{{ $product->botanical_name }}</p>@endif
        <p>{{ $product->description }}</p>
        <dl class="specs">
            <div><dt>Объём</dt><dd>{{ $product->volume_ml }} мл</dd></div>
            <div><dt>Метод получения</dt><dd>{{ $product->extraction_method ?: '—' }}</dd></div>
            <div><dt>Страна происхождения</dt><dd>{{ $product->country_of_origin ?: '—' }}</dd></div>
            <div><dt>Остаток</dt><dd>{{ $product->stock_quantity }}</dd></div>
        </dl>
        <div class="buy-panel">
            <strong>{{ number_format($product->price, 0, ',', ' ') }} ₽</strong>
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <input type="number" name="quantity" min="1" max="{{ $product->stock_quantity }}" value="1" @disabled(!$product->isAvailable())>
                <button class="btn" @disabled(!$product->isAvailable())>Добавить в корзину</button>
            </form>
        </div>
        @if(!$product->isAvailable())<p class="alert error">Товар временно отсутствует.</p>@endif
    </div>
</div>

@if($product->attributes->isNotEmpty())
<section class="section">
    <h2>Характеристики и рекомендации</h2>
    <dl class="attributes">
        @foreach($product->attributes as $attribute)
            <div><dt>{{ $attribute->name }}</dt><dd>{{ $attribute->value }}</dd></div>
        @endforeach
    </dl>
</section>
@endif

@if($related->isNotEmpty())
<section class="section">
    <h2>Похожие товары</h2>
    <div class="cards-grid four">
        @foreach($related as $product)
            @include('catalog.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif
@endsection
