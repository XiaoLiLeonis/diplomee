<article class="product-card">
    <a href="{{ route('catalog.show', $product->slug) }}" class="product-image">
        <img src="{{ $product->mainImage() ?: asset('images/products/placeholder.svg') }}" alt="{{ $product->name }}">
    </a>
    <div class="product-body">
        <p class="muted">{{ $product->category?->name }}</p>
        <h3><a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a></h3>
        <p>{{ $product->botanical_name }}</p>
        <div class="product-meta">
            <strong>{{ number_format($product->price, 0, ',', ' ') }} ₽</strong>
            <span>{{ $product->stock_quantity > 0 ? 'В наличии: '.$product->stock_quantity : 'Нет в наличии' }}</span>
        </div>
        <form method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button class="btn wide" @disabled(!$product->isAvailable())>В корзину</button>
        </form>
    </div>
</article>
