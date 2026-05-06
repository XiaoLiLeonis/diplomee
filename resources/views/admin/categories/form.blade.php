@extends('admin.layout')
@section('title', $category->exists ? 'Редактирование категории' : 'Создание категории')
@section('admin')
<h1>{{ $category->exists ? 'Редактирование категории' : 'Создание категории' }}</h1>
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card form-card">
@csrf @if($category->exists) @method('PUT') @endif
<label>Название<input name="name" value="{{ old('name', $category->name) }}" required></label>
<label>Slug<input name="slug" value="{{ old('slug', $category->slug) }}"></label>
<label>Описание<textarea name="description">{{ old('description', $category->description) }}</textarea></label>
<label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))> Активна</label>
<button class="btn">Сохранить</button>
</form>
@endsection
