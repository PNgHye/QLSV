

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width: 900px;">

    <h4 class="text-center mb-3">Sản phẩm</h4>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Tìm kiếm -->
    <form method="GET" action="<?php echo e(route('products.index')); ?>">
        <input type="text" name="search" placeholder="Tìm kiếm"
            class="form-control mb-3">
    </form>

    <!-- Form thêm -->
    <form method="POST" action="<?php echo e(route('products.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="row mb-2">
            <div class="col-8">
                <input type="text" name="name" placeholder="Tên sản phẩm"
                    class="form-control custom-input">
            </div>
            <div class="col-4">
                <input type="number" name="quantity" placeholder="Số lượng"
                    class="form-control custom-input">
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-4">
                <input type="number" name="price" placeholder="Giá tiền"
                    class="form-control custom-input">
            </div>

            <div class="col-4">
                <select name="category" class="form-control custom-input">
                    <option value="">-- Chọn tình trạng --</option>
                    <option value="Hết hàng">Hết hàng</option>
                    <option value="Sắp hết">Sắp hết</option>
                    <option value="Còn hàng">Còn hàng</option>
                </select>
            </div>

            <div class="col-4">
                <input type="file" name="image" class="form-control custom-input">
            </div>
        </div>

        <button class="btn btn-secondary mb-3">Thêm</button>
    </form>

    <!-- Danh sách -->
    <h5>Danh sách sản phẩm</h5>

    <table class="table align-middle">
        <thead>
            <tr>
                <th></th>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá tiền</th>
                <th>Tình trạng</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><input type="checkbox"></td>

                <!-- HIỂN THỊ ẢNH -->
                <td>
    <?php if(!empty($p->image) && file_exists(public_path('images/'.$p->image))): ?>
        <img src="<?php echo e(asset('images/'.$p->image)); ?>"
             style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
    <?php else: ?>
        <span style="color:red">Không có ảnh</span>
    <?php endif; ?>
</td>

                <td><?php echo e($p->name); ?></td>
                <td><?php echo e($p->quantity); ?></td>
                <td><?php echo e($p->price); ?></td>

                <td>
                    <?php if($p->quantity == 0): ?>
                        <span class="text-danger">Hết hàng</span>
                    <?php elseif($p->quantity <= 5): ?>
                        <span class="text-warning">Sắp hết</span>
                    <?php else: ?>
                        <span class="text-success">Còn hàng</span>
                    <?php endif; ?>
                </td>

                <td>
                    <a href="<?php echo e(route('products.edit',$p->id)); ?>"
                        class="btn btn-sm btn-outline-dark">Sửa</a>

                    <form action="<?php echo e(route('products.destroy',$p->id)); ?>" method="POST"
                        style="display:inline"
                        onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger">🗑</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php echo e($products->links()); ?>

</div>

<style>
    .custom-input{
        border-radius: 10px;
        border: 2px solid #ccc;
        padding: 10px;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/products/index.blade.php ENDPATH**/ ?>