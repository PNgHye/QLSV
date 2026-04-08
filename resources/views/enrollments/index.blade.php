<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký môn học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<a href="/" class="btn btn-secondary mb-3">← Quay về Home</a>

<h2>Đăng ký môn học</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('enrollments.store') }}">
    @csrf

    <div class="mb-3">
        <label>Tên sinh viên</label>
        <input type="text" name="student_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tên môn học</label>
        <input type="text" name="course_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Số tín chỉ</label>
        <input type="number" name="credits" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Đăng ký</button>
</form>

<hr>

<h4>Danh sách đăng ký</h4>

<table class="table table-bordered">
    <tr>
        <th>Sinh viên</th>
        <th>Môn học</th>
        <th>Tín chỉ</th>
        <th>Xóa</th>
    </tr>

    @foreach($enrollments as $e)
    <tr>
        <td>{{ $e->student->name }}</td>
        <td>{{ $e->course->name }}</td>
        <td>{{ $e->course->credits }}</td>
        <td>
            <form method="POST" action="{{ route('enrollments.destroy', $e->id) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>