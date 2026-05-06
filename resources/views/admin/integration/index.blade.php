@extends('admin.layout')
@section('title', 'Журнал интеграции')
@section('admin')
<h1>Журнал интеграции с 1С</h1>
<form method="GET" class="filters small">
<select name="status"><option value="">Все статусы</option>@foreach(['success','failed','pending'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select>
<select name="entity_type"><option value="">Все сущности</option>@foreach(['product','stock','price','order'] as $type)<option value="{{ $type }}" @selected(request('entity_type')===$type)>{{ $type }}</option>@endforeach</select>
<button class="btn">Показать</button>
</form>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Дата</th><th>Направление</th><th>Сущность</th><th>Внешний ID</th><th>Статус</th><th>Ошибка</th></tr></thead><tbody>
@foreach($logs as $log)
<tr><td>{{ $log->id }}</td><td>{{ $log->created_at }}</td><td>{{ $log->direction }}</td><td>{{ $log->entity_type }}</td><td>{{ $log->external_id }}</td><td>{{ $log->status }}</td><td>{{ $log->error_message }}</td></tr>
@endforeach
</tbody></table></div>
{{ $logs->links() }}
@endsection
