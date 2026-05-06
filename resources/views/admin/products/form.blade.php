@extends('admin.layout')
@section('title', $product->exists ? 'Редактирование товара' : 'Создание товара')
@section('admin')
<h1>{{ $product->exists ? 'Редактирование товара' : 'Создание товара' }}</h1>
<form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card form-card wide-form">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <div class="form-grid">
        <label>Название<input name="name" value="{{ old('name', $product->name) }}" required></label>
        <label>Slug<input name="slug" value="{{ old('slug', $product->slug) }}"></label>
        <label>Внешний ID 1С<input name="external_id" value="{{ old('external_id', $product->external_id) }}"></label>
        <label>Категория<select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label>Ботаническое название<input name="botanical_name" value="{{ old('botanical_name', $product->botanical_name) }}"></label>
        <label>Метод получения<input name="extraction_method" value="{{ old('extraction_method', $product->extraction_method) }}"></label>
        <label>Страна<input name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin) }}"></label>
        <label>Объём, мл<input type="number" step="0.01" name="volume_ml" value="{{ old('volume_ml', $product->volume_ml) }}"></label>
        <label>Цена<input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"></label>
        <label>Остаток<input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}"></label>
    </div>
    <label>Описание<textarea name="description">{{ old('description', $product->description) }}</textarea></label>
    <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Отображать в каталоге</label>
    <button class="btn">Сохранить</button>
</form>
@endsection
