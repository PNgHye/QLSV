<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết đơn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/orders" class="btn btn-secondary mb-3">← Quay lại</a>

<h3>Chi tiết đơn hàng</h3>

<p><strong>Khách:</strong> <?php echo e($order->customer_name); ?></p>
<p><strong>Tổng tiền:</strong> <?php echo e($order->total); ?></p>

<table class="table table-bordered">
<tr>
    <th>Sản phẩm</th>
    <th>Số lượng</th>
    <th>Giá</th>
</tr>

<?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($item->product_name); ?></td>
    <td><?php echo e($item->quantity); ?></td>
    <td><?php echo e($item->price); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

</body>
</html><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/orders/show.blade.php ENDPATH**/ ?>