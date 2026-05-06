@extends('layouts.app')
@section('title', 'Оформление заказа')
@section('content')
<h1>Оформление заказа</h1>
<div class="checkout-grid">
    <form method="POST" action="{{ route('checkout.store') }}" class="card form-card">
        @csrf
        <label>ФИО*<input name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required></label>
        <label>Телефон*<input name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required></label>
        <label>Email<input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}"></label>
        <label>Адрес доставки<textarea name="delivery_address">{{ old('delivery_address') }}</textarea></label>
        <label>Комментарий<textarea name="comment">{{ old('comment') }}</textarea></label>
        <button class="btn">Подтвердить заказ</button>
    </form>
    <aside class="card">
        <h3>Состав заказа</h3>
        @foreach($cart->items as $item)
            <div class="order-line"><span>{{ $item->product->name }} × {{ $item->quantity }}</span><strong>{{ number_format($item->subtotal(), 0, ',', ' ') }} ₽</strong></div>
        @endforeach
        <hr>
        <div class="order-line total"><span>Итого</span><strong>{{ number_format($cart->total(), 0, ',', ' ') }} ₽</strong></div>
    </aside>
</div>
@endsection
