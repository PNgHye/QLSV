<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Customer;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('customer')->get();
        return view('appointments.index', compact('appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'date' => 'required|date',
            'time' => 'required'
        ]);

        // ❌ không cho đặt ngày quá khứ
        if ($request->date < date('Y-m-d')) {
            return back()->with('error', 'Không được đặt ngày quá khứ');
        }

        // 🔹 FIX: tạo customer đúng cách (KHÔNG dùng firstOrCreate lỗi)
        $customer = Customer::where('name', $request->customer_name)->first();

        if (!$customer) {
            $customer = Customer::create([
                'name' => $request->customer_name
            ]);
        }

        // ❌ check trùng lịch
        $exists = Appointment::where('date', $request->date)
            ->where('time', $request->time)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Trùng lịch');
        }

        // ✅ tạo appointment
        Appointment::create([
            'customer_id' => $customer->id,
            'date' => $request->date,
            'time' => $request->time
        ]);

        return back()->with('success', 'Đặt lịch thành công');
    }

    public function destroy($id)
    {
        Appointment::destroy($id);
        return back()->with('success', 'Đã hủy lịch');
    }
}