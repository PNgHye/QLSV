<!DOCTYPE html>
<html>
<head>
    <title>Tạo đơn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/orders" class="btn btn-secondary mb-3">← Quay lại</a>

<h3>Tạo đơn hàng</h3>

<?php if(session('error')): ?>
<div class="alert alert-danger"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('orders.store')); ?>">
<?php echo csrf_field(); ?>

<div class="mb-3">
    <label>Tên khách</label>
    <input name="customer_name" class="form-control" required>
</div>

<div id="products">
    <div class="row mb-2">
        <div class="col">
            <input name="products[0][name]" class="form-control" placeholder="Tên SP">
        </div>
        <div class="col">
            <input name="products[0][quantity]" class="form-control" placeholder="Số lượng">
        </div>
        <div class="col">
            <input name="products[0][price]" class="form-control" placeholder="Giá">
        </div>
    </div>
</div>

<button type="button" onclick="addProduct()" class="btn btn-success mb-2">
    + Thêm sản phẩm
</button>

<br>

<button type="submit" class="btn btn-primary">Lưu đơn</button>

</form>

<script>
let i = 1;
function addProduct(){
    let html = `
    <div class="row mb-2">
        <div class="col">
            <input name="products[${i}][name]" class="form-control" placeholder="Tên SP">
        </div>
        <div class="col">
            <input name="products[${i}][quantity]" class="form-control" placeholder="Số lượng">
        </div>
        <div class="col">
            <input name="products[${i}][price]" class="form-control" placeholder="Giá">
        </div>
    </div>`;
    document.getElementById('products').insertAdjacentHTML('beforeend', html);
    i++;
}
</script>

</body>
</html><?php /**PATH C:\xampp\htdocs\qlsv\resources\views/orders/create.blade.php ENDPATH**/ ?>