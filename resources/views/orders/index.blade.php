<!DOCTYPE html>
<html>
<head>
    <title>Danh sách đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/" class="btn btn-secondary mb-3">← Home</a>
<a href="/orders/create" class="btn btn-primary mb-3">+ Tạo đơn</a>

<h3>Danh sách đơn hàng</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
<tr>
    <th>Khách</th>
    <th>Tổng tiền</th>
    <th>Trạng thái</th>
    <th>Action</th>
</tr>

@foreach($orders as $o)
<tr>
    <td>{{ $o->customer_name }}</td>
    <td>{{ $o->total }}</td>
    <td>
        @if($o->status == 'pending')
            <span class="badge bg-warning">Pending</span>
        @elseif($o->status == 'processing')
            <span class="badge bg-info">Processing</span>
        @else
            <span class="badge bg-success">Completed</span>
        @endif
    </td>
    <td>
        <a href="/orders/{{ $o->id }}" class="btn btn-info btn-sm">Xem</a>
        <a href="/orders/status/{{ $o->id }}" class="btn btn-dark btn-sm">Đổi trạng thái</a>
    </td>
</tr>
@endforeach
</table>

</body>
</html>