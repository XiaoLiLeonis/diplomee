@extends('admin.layout')
@section('title', 'Заказ №'.$order->id)
@section('admin')
<h1>Заказ №{{ $order->id }}</h1>
<div class="card">
<p><strong>Покупатель:</strong> {{ $order->customer_name }}, {{ $order->customer_phone }}, {{ $order->customer_email }}</p>
<p><strong>Адрес:</strong> {{ $order->delivery_address ?: '—' }}</p>
<p><strong>Комментарий:</strong> {{ $order->comment ?: '—' }}</p>
<p><strong>1С:</strong> {{ $order->one_c_order_id ?: 'не передан' }} / {{ $order->sync_status }}</p>
<form method="POST" action="{{ route('admin.orders.status', $order) }}" class="inline-edit">
@csrf @method('PATCH')
<select name="status">@foreach(['new'=>'Новый','processing'=>'В обработке','completed'=>'Завершён','cancelled'=>'Отменён'] as $key=>$label)<option value="{{ $key }}" @selected($order->status===$key)>{{ $label }}</option>@endforeach</select>
<button class="btn secondary">Обновить статус</button>
</form>
</div>
<div class="table-wrap"><table><thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead><tbody>
@foreach($order->items as $item)
<tr><td>{{ $item->product_name_snapshot }}</td><td>{{ $item->price_snapshot }}</td><td>{{ $item->quantity }}</td><td>{{ $item->subtotal }}</td></tr>
@endforeach
</tbody></table></div>
@endsection
