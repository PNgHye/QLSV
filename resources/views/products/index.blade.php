@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 900px;">

    <h4 class="text-center mb-3">Sản phẩm</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tìm kiếm -->
    <form method="GET" action="{{ route('products.index') }}">
        <input type="text" name="search" placeholder="Tìm kiếm"
            class="form-control mb-3">
    </form>

    <!-- Form thêm -->
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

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
            @foreach($products as $p)
            <tr>
                <td><input type="checkbox"></td>

                <!-- HIỂN THỊ ẢNH -->
                <td>
    @if(!empty($p->image) && file_exists(public_path('images/'.$p->image)))
        <img src="{{ asset('images/'.$p->image) }}"
             style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
    @else
        <span style="color:red">Không có ảnh</span>
    @endif
</td>

                <td>{{ $p->name }}</td>
                <td>{{ $p->quantity }}</td>
                <td>{{ $p->price }}</td>

                <td>
                    @if($p->quantity == 0)
                        <span class="text-danger">Hết hàng</span>
                    @elseif($p->quantity <= 5)
                        <span class="text-warning">Sắp hết</span>
                    @else
                        <span class="text-success">Còn hàng</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('products.edit',$p->id) }}"
                        class="btn btn-sm btn-outline-dark">Sửa</a>

                    <form action="{{ route('products.destroy',$p->id) }}" method="POST"
                        style="display:inline"
                        onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">🗑</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
</div>

<style>
    .custom-input{
        border-radius: 10px;
        border: 2px solid #ccc;
        padding: 10px;
    }
</style>
@endsection