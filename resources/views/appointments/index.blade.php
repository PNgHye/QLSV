<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/" class="btn btn-secondary mb-3">← Home</a>

<h3>Đặt lịch</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="/appointments">
@csrf

<input name="customer_name" class="form-control mb-2" placeholder="Tên khách">

<input type="date" name="date" class="form-control mb-2">

<input type="time" name="time" class="form-control mb-2">

<button class="btn btn-primary">Đặt lịch</button>
</form>

<hr>

<h4>Danh sách lịch</h4>

<table class="table table-bordered">
<tr>
    <th>Khách</th>
    <th>Ngày</th>
    <th>Giờ</th>
    <th>Hủy</th>
</tr>

@foreach($appointments as $a)
<tr>
    <td>{{ $a->customer->name }}</td>
    <td>{{ $a->date }}</td>
    <td>{{ $a->time }}</td>
    <td>
        <form method="POST" action="/appointments/{{ $a->id }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hủy</button>
        </form>
    </td>
</tr>
@endforeach
</table>

</body>
</html>