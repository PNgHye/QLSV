<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;

class EnrollmentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        $courses = Course::all();
        $enrollments = Enrollment::with('student', 'course')->get();

        return view('enrollments.index', compact('students', 'courses', 'enrollments'));
    }

    public function store(Request $request)
{
    $request->validate([
        'student_name' => 'required',
        'course_name' => 'required',
        'credits' => 'required|integer'
    ]);

    // 🔹 tìm sinh viên theo tên
    $student = Student::where('name', $request->student_name)->first();

    // nếu chưa có → tạo mới (điền tạm major + email)
    if (!$student) {
        $student = Student::create([
            'name' => $request->student_name,
            'major' => 'Chưa cập nhật',
            'email' => $request->student_name . '@gmail.com'
        ]);
    }

    // 🔹 course
    $course = Course::where('name', $request->course_name)->first();

    if (!$course) {
        $course = Course::create([
            'name' => $request->course_name,
            'credits' => $request->credits
        ]);
    }

    // ❌ trùng
    if (Enrollment::where('student_id', $student->id)
        ->where('course_id', $course->id)
        ->exists()) {
        return back()->with('error', 'Đã đăng ký rồi');
    }

    // ✅ tín chỉ
    $totalCredits = Enrollment::where('student_id', $student->id)
        ->join('courses', 'courses.id', '=', 'enrollments.course_id')
        ->sum('courses.credits');

    if ($totalCredits + $course->credits > 18) {
        return back()->with('error', 'Vượt quá 18 tín chỉ');
    }

    // lưu
    Enrollment::create([
        'student_id' => $student->id,
        'course_id' => $course->id
    ]);

    return back()->with('success', 'Đăng ký thành công');
}

    public function destroy($id)
    {
        Enrollment::destroy($id);
        return back()->with('success', 'Đã xóa');
    }
}
