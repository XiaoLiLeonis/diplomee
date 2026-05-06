<div class="table-wrap">
<table>
<thead><tr><th>№</th><th>Покупатель</th><th>Телефон</th><th>Сумма</th><th>Статус</th><th>Синхронизация</th><th></th></tr></thead>
<tbody>
@forelse($orders as $order)
<tr>
<td>{{ $order->id }}</td><td>{{ $order->customer_name }}</td><td>{{ $order->customer_phone }}</td><td>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td><td>{{ $order->statusLabel() }}</td><td>{{ $order->sync_status }}</td><td><a href="{{ route('admin.orders.show', $order) }}">Открыть</a></td>
</tr>
@empty
<tr><td colspan="7">Нет заказов.</td></tr>
@endforelse
</tbody>
</table>
</div>
