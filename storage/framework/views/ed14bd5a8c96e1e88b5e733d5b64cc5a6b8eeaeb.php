<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký môn học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/" class="btn btn-secondary mb-3">← Quay về Home</a>

<h2>Đăng ký môn học</h2>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('enrollments.store')); ?>">
    <?php echo csrf_field(); ?>

    <div class="mb-3">
        <label>Tên sinh viên</label>
        <input type="text" name="student_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tên môn học</label>
        <input type="text" name="course_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Số tín chỉ</label>
        <input type="number" name="credits" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Đăng ký</button>
</form>

<hr>

<h4>Danh sách đăng ký</h4>

<table class="table table-bordered">
    <tr>
        <th>Sinh viên</th>
        <th>Môn học</th>
        <th>Tín chỉ</th>
        <th>Xóa</th>
    </tr>

    <?php $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($e->student->name); ?></td>
        <td><?php echo e($e->course->name); ?></td>
        <td><?php echo e($e->course->credits); ?></td>
        <td>
            <form method="POST" action="<?php echo e(route('enrollments.destroy', $e->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

</body>
</html><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/enrollments/index.blade.php ENDPATH**/ ?>