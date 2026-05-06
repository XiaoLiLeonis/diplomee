@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<form method="POST" action="{{ route('login.store') }}" class="card auth-card">
    @csrf
    <h1>Вход</h1>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Пароль<input type="password" name="password" required></label>
    <label class="checkbox"><input type="checkbox" name="remember" value="1"> Запомнить меня</label>
    <button class="btn">Войти</button>
    <p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</form>
@endsection
