@extends('layouts.app')

@section('content')
<div class="container" style="max-width:600px">

    <h4 class="mb-3">Thêm sản phẩm</h4>

    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <input type="text" name="name" placeholder="Tên sản phẩm"
            class="form-control mb-2">

        <input type="number" name="quantity" placeholder="Số lượng"
            class="form-control mb-2">

        <input type="number" name="price" placeholder="Giá tiền"
            class="form-control mb-2">

        <input type="text" name="category" placeholder="Tình trạng"
            class="form-control mb-3">

        <button class="btn btn-primary">Thêm</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>

</div>
@endsection