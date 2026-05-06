@extends('admin.layout')
@section('title', 'Категории')
@section('admin')
<div class="section-head"><h1>Категории</h1><a class="btn" href="{{ route('admin.categories.create') }}">Добавить категорию</a></div>
<div class="table-wrap">
<table><thead><tr><th>ID</th><th>Название</th><th>Slug</th><th>Товары</th><th>Активна</th><th></th></tr></thead><tbody>
@foreach($categories as $category)
<tr><td>{{ $category->id }}</td><td>{{ $category->name }}</td><td>{{ $category->slug }}</td><td>{{ $category->products_count }}</td><td>{{ $category->is_active ? 'Да' : 'Нет' }}</td><td class="actions"><a href="{{ route('admin.categories.edit', $category) }}">Ред.</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}">@csrf @method('DELETE')<button class="link-button danger">Откл.</button></form></td></tr>
@endforeach
</tbody></table>
</div>
{{ $categories->links() }}
@endsection
