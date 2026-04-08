<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sắp xếp theo giá
        $query->orderBy('price', 'asc');

        $products = $query->paginate(5);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('image'); // 🔥 bỏ image ra xử lý riêng

        // Upload ảnh
        if ($request->hasFile('image')) {

            // Tạo tên file duy nhất
            $filename = time() . '_' . uniqid() . '.' . $request->image->extension();

            // Tạo thư mục nếu chưa có
            $path = public_path('images');
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            // Lưu file
            $request->image->move($path, $filename);

            $data['image'] = $filename;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('image');

        // Nếu có ảnh mới
        if ($request->hasFile('image')) {

            // Xóa ảnh cũ (nếu có)
            if ($product->image && file_exists(public_path('images/' . $product->image))) {
                unlink(public_path('images/' . $product->image));
            }

            // Tạo tên mới
            $filename = time() . '_' . uniqid() . '.' . $request->image->extension();

            // Lưu ảnh
            $request->image->move(public_path('images'), $filename);

            $data['image'] = $filename;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(Product $product)
    {
        // Xóa ảnh khi xóa sản phẩm
        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công!');
    }
}