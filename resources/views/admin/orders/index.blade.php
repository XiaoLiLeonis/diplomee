@extends('admin.layout')
@section('title', 'Заказы')
@section('admin')
<h1>Заказы</h1>
<form method="GET" class="filters small">
<input name="q" value="{{ request('q') }}" placeholder="№, ФИО или телефон">
<select name="status"><option value="">Все статусы</option>@foreach(['new'=>'Новый','processing'=>'В обработке','completed'=>'Завершён','cancelled'=>'Отменён'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select>
<button class="btn">Найти</button>
</form>
@include('admin.orders.partials.table', ['orders' => $orders])
{{ $orders->links() }}
@endsection
