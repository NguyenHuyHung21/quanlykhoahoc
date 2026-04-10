@extends('layouts.master')

@section('content')

<h2>➕ Thêm khóa học</h2>

{{-- HIỂN THỊ LỖI --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- TÊN KHÓA HỌC -->
    <div class="mb-3">
        <label>Tên khóa học</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <!-- SỐ BUỔI -->
    <div class="mb-3">
        <label>Số buổi học</label>
        <input type="number" name="total_lessons" class="form-control">
    </div>

    <!-- GIÁ -->
    <div class="mb-3">
        <label>Giá</label>
        <input type="number" name="price" class="form-control">
    </div>

    <!-- MÔ TẢ -->
    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <!-- ẢNH -->
    <div class="mb-3">
        <label>Ảnh</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
    <label>Trạng thái</label>
    <select name="status" class="form-control">
        <option value="draft">Bản nháp</option>
        <option value="published">Hiển thị</option>
    </select>
</div>
    <button class="btn btn-success">Lưu</button>
</form>
@endsection