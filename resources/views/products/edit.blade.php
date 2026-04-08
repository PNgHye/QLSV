@extends('layouts.app')

@section('content')
<div class="container" style="max-width:600px">

    <h4 class="mb-3">Sửa sản phẩm</h4>

    <form method="POST" action="{{ route('products.update',$product->id) }}">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $product->name }}"
            class="form-control mb-2">

        <input type="number" name="quantity" value="{{ $product->quantity }}"
            class="form-control mb-2">

        <input type="number" name="price" value="{{ $product->price }}"
            class="form-control mb-2">

        <<select name="category" class="form-control mb-3">
    <option value="Hết hàng" {{ $product->category == 'Hết hàng' ? 'selected' : '' }}>Hết hàng</option>
    <option value="Sắp hết" {{ $product->category == 'Sắp hết' ? 'selected' : '' }}>Sắp hết</option>
    <option value="Còn hàng" {{ $product->category == 'Còn hàng' ? 'selected' : '' }}>Còn hàng</option>
</select>

        <button class="btn btn-warning">Cập nhật</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>

</div>
@endsection