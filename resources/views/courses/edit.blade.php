@extends('layouts.master')

@section('content')

<h2>✏️ Sửa khóa học</h2>

<form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Tên</label>
        <input type="text" name="name" class="form-control" value="{{ $course->name }}">
    </div>

    <div class="mb-3">
        <label>Giá</label>
        <input type="number" name="price" class="form-control" value="{{ $course->price }}">
    </div>

    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" class="form-control">{{ $course->description }}</textarea>
    </div>

    <div class="mb-3">
    <label>Số buổi học</label>
    <input type="number" name="total_lessons" 
        class="form-control" 
        value="{{ $course->total_lessons }}">
</div>

    <button class="btn btn-primary">Cập nhật</button>
</form>

@endsection