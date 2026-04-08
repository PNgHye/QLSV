@extends('layouts.app')

@section('content')

<h2>Thêm sinh viên</h2>

<form method="POST" action="/students">
    @csrf

    <input type="text" name="name" placeholder="Tên" class="form-control mb-2">

    <input type="text" name="major" placeholder="Ngành" class="form-control mb-2">

    <input type="email" name="email" placeholder="Email" class="form-control mb-2">

    <button class="btn btn-primary">Thêm</button>
</form>

@endsection