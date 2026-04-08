<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/" class="btn btn-secondary mb-3">← Home</a>

<h3>Đặt lịch</h3>

<?php if(session('success')): ?>
<div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if(session('error')): ?>
<div class="alert alert-danger"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<form method="POST" action="/appointments">
<?php echo csrf_field(); ?>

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

<?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($a->customer->name); ?></td>
    <td><?php echo e($a->date); ?></td>
    <td><?php echo e($a->time); ?></td>
    <td>
        <form method="POST" action="/appointments/<?php echo e($a->id); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button class="btn btn-danger btn-sm">Hủy</button>
        </form>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

</body>
</html><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/appointments/index.blade.php ENDPATH**/ ?>