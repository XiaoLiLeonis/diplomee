@extends('admin.layout')
@section('title', 'Товары')
@section('admin')
<div class="section-head"><h1>Товары</h1><a class="btn" href="{{ route('admin.products.create') }}">Добавить товар</a></div>
<div class="table-wrap">
<table>
<thead><tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>1С ID</th><th></th></tr></thead>
<tbody>
@foreach($products as $product)
<tr>
<td>{{ $product->id }}</td><td>{{ $product->name }}</td><td>{{ $product->category?->name }}</td><td>{{ $product->price }}</td><td>{{ $product->stock_quantity }}</td><td>{{ $product->external_id }}</td>
<td class="actions"><a href="{{ route('admin.products.edit', $product) }}">Ред.</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}">@csrf @method('DELETE')<button class="link-button danger">Откл.</button></form></td>
</tr>
@endforeach
</tbody>
</table>
</div>
{{ $products->links() }}
@endsection
