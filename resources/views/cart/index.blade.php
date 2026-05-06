@extends('layouts.app')
@section('title', 'Корзина')
@section('content')
<h1>Корзина</h1>
@if($cart->items->isEmpty())
    <p>Корзина пуста. <a href="{{ route('catalog.index') }}">Перейти в каталог</a></p>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead>
            <tbody>
            @foreach($cart->items as $item)
                <tr>
                    <td><a href="{{ route('catalog.show', $item->product->slug) }}">{{ $item->product->name }}</a></td>
                    <td>{{ number_format($item->product->price, 0, ',', ' ') }} ₽</td>
                    <td>
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="quantity-form">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}">
                            <button class="btn secondary">OK</button>
                        </form>
                    </td>
                    <td>{{ number_format($item->subtotal(), 0, ',', ' ') }} ₽</td>
                    <td>
                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf @method('DELETE')
                            <button class="link-button danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="cart-summary">
        <strong>Итого: {{ number_format($cart->total(), 0, ',', ' ') }} ₽</strong>
        <a class="btn" href="{{ route('checkout.index') }}">Оформить заказ</a>
    </div>
@endif
@endsection
