<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    // danh sách
    public function index()
    {
        $orders = Order::all();
        return view('orders.index', compact('orders'));
    }

    // form tạo
    public function create()
    {
        return view('orders.create');
    }

    // lưu đơn
    public function store(Request $request)
    {
        if (!$request->products || count($request->products) == 0) {
            return back()->with('error', 'Đơn không được rỗng');
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'status' => 'pending'
        ]);

        $total = 0;

        foreach ($request->products as $p) {
            $subtotal = $p['quantity'] * $p['price'];
            $total += $subtotal;

            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $p['name'],
                'quantity' => $p['quantity'],
                'price' => $p['price']
            ]);
        }

        $order->update(['total' => $total]);

        return redirect()->route('orders.index')->with('success', 'Tạo đơn thành công');
    }

    // xem chi tiết
    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // cập nhật trạng thái
    public function updateStatus($id)
    {
        $order = Order::find($id);

        if ($order->status == 'pending') $order->status = 'processing';
        else if ($order->status == 'processing') $order->status = 'completed';

        $order->save();

        return back();
    }
}