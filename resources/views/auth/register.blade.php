@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
<form method="POST" action="{{ route('register.store') }}" class="card auth-card">
    @csrf
    <h1>Регистрация</h1>
    <label>Имя<input name="name" value="{{ old('name') }}" required></label>
    <label>Телефон<input name="phone" value="{{ old('phone') }}"></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Пароль<input type="password" name="password" required></label>
    <label>Повтор пароля<input type="password" name="password_confirmation" required></label>
    <button class="btn">Создать аккаунт</button>
</form>
@endsection
