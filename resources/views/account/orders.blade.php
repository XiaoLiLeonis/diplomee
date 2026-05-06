@extends('layouts.app')
@section('title', 'Мои заказы')
@section('content')
<h1>Мои заказы</h1>
<div class="table-wrap">
<table>
    <thead><tr><th>№</th><th>Дата</th><th>Сумма</th><th>Статус</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
            <td>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
            <td>{{ $order->statusLabel() }}</td>
            <td><a href="{{ route('account.orders.show', $order) }}">Открыть</a></td>
        </tr>
    @empty
        <tr><td colspan="5">Заказов пока нет.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $orders->links() }}
@endsection
