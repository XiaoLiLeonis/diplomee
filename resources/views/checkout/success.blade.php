@extends('layouts.app')
@section('title', 'Заказ оформлен')
@section('content')
<div class="card success-card">
    <h1>Заказ №{{ $orderId }} оформлен</h1>
    <p>Информация сохранена в базе данных. Заказ ожидает передачи в систему «1С:Предприятие» через интеграционный API.</p>
    <a class="btn" href="{{ route('catalog.index') }}">Вернуться в каталог</a>
</div>
@endsection
