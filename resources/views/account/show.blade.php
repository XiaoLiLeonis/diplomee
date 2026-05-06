@extends('layouts.app')
@section('title', 'Заказ №'.$order->id)
@section('content')
<h1>Заказ №{{ $order->id }}</h1>
<p>Статус: <strong>{{ $order->statusLabel() }}</strong></p>
<div class="table-wrap">
<table>
    <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead>
    <tbody>
    @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product_name_snapshot }}</td>
            <td>{{ number_format($item->price_snapshot, 0, ',', ' ') }} ₽</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->subtotal, 0, ',', ' ') }} ₽</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
