@extends('layouts.app')

@section('content')

<h2>Danh sách sinh viên</h2>

<a href="/students/create" class="btn btn-success mb-3">Thêm</a>

<form method="GET" class="mb-3">
    <input name="search" placeholder="Tìm tên">
    <select name="sort">
        <option value="asc">A-Z</option>
        <option value="desc">Z-A</option>
    </select>
    <button class="btn btn-primary">Search</button>
</form>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Tên</th>
    <th>Ngành</th>
    <th>Email</th>
</tr>

@foreach($students as $s)
<tr>
    <td>{{ $s->id }}</td>
    <td>{{ $s->name }}</td>
    <td>{{ $s->major }}</td>
    <td>{{ $s->email }}</td>
</tr>
@endforeach
</table>

{{ $students->links() }}

@endsection