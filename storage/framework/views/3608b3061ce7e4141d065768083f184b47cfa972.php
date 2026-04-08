

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width:600px">

    <h4 class="mb-3">Sửa sản phẩm</h4>

    <form method="POST" action="<?php echo e(route('products.update',$product->id)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <input type="text" name="name" value="<?php echo e($product->name); ?>"
            class="form-control mb-2">

        <input type="number" name="quantity" value="<?php echo e($product->quantity); ?>"
            class="form-control mb-2">

        <input type="number" name="price" value="<?php echo e($product->price); ?>"
            class="form-control mb-2">

        <<select name="category" class="form-control mb-3">
    <option value="Hết hàng" <?php echo e($product->category == 'Hết hàng' ? 'selected' : ''); ?>>Hết hàng</option>
    <option value="Sắp hết" <?php echo e($product->category == 'Sắp hết' ? 'selected' : ''); ?>>Sắp hết</option>
    <option value="Còn hàng" <?php echo e($product->category == 'Còn hàng' ? 'selected' : ''); ?>>Còn hàng</option>
</select>

        <button class="btn btn-warning">Cập nhật</button>
        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">Quay lại</a>
    </form>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/products/edit.blade.php ENDPATH**/ ?>