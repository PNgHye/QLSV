

<?php $__env->startSection('content'); ?>

<h2>Thêm sản phẩm</h2>

<form method="POST" action="/products">
<?php echo csrf_field(); ?>

<input name="name" class="form-control mb-2" placeholder="Tên">
<input name="price" class="form-control mb-2" placeholder="Giá">
<input name="quantity" class="form-control mb-2" placeholder="Số lượng">
<input name="category" class="form-control mb-2" placeholder="Danh mục">

<button class="btn btn-primary">Lưu</button>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/products/create.blade.php ENDPATH**/ ?>