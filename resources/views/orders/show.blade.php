<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết đơn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/orders" class="btn btn-secondary mb-3">← Quay lại</a>

<h3>Chi tiết đơn hàng</h3>

<p><strong>Khách:</strong> {{ $order->customer_name }}</p>
<p><strong>Tổng tiền:</strong> {{ $order->total }}</p>

<table class="table table-bordered">
<tr>
    <th>Sản phẩm</th>
    <th>Số lượng</th>
    <th>Giá</th>
</tr>

@foreach($order->items as $item)
<tr>
    <td>{{ $item->product_name }}</td>
    <td>{{ $item->quantity }}</td>
    <td>{{ $item->price }}</td>
</tr>
@endforeach
</table>

</body>
</html>