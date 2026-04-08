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

<?php if(session('success')): ?>
<div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<table class="table table-bordered">
<tr>
    <th>Khách</th>
    <th>Tổng tiền</th>
    <th>Trạng thái</th>
    <th>Action</th>
</tr>

<?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($o->customer_name); ?></td>
    <td><?php echo e($o->total); ?></td>
    <td>
        <?php if($o->status == 'pending'): ?>
            <span class="badge bg-warning">Pending</span>
        <?php elseif($o->status == 'processing'): ?>
            <span class="badge bg-info">Processing</span>
        <?php else: ?>
            <span class="badge bg-success">Completed</span>
        <?php endif; ?>
    </td>
    <td>
        <a href="/orders/<?php echo e($o->id); ?>" class="btn btn-info btn-sm">Xem</a>
        <a href="/orders/status/<?php echo e($o->id); ?>" class="btn btn-dark btn-sm">Đổi trạng thái</a>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

</body>
</html><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/orders/index.blade.php ENDPATH**/ ?>