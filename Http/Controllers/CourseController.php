<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Str;
use App\Http\Requests\CourseRequest;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('lessons')
            ->with('enrollments')
            ->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        // 🔥 FIX STATUS (QUAN TRỌNG)
        $data['status'] = $request->status ?? 1;

        // Tạo slug không trùng
        $slug = Str::slug($request->name);
        $count = Course::where('slug', 'LIKE', "$slug%")->count();
        $data['slug'] = $count ? $slug . '-' . ($count + 1) : $slug;

        // Upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Thêm khóa học thành công!');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, $id)
    {
        $course = Course::findOrFail($id);

        $data = $request->validated();

        // 🔥 FIX STATUS
        $data['status'] = $request->status ?? 1;

        // Slug không trùng (trừ chính nó)
        $slug = Str::slug($request->name);
        $count = Course::where('slug', 'LIKE', "$slug%")
            ->where('id', '!=', $id)
            ->count();

        $data['slug'] = $count ? $slug . '-' . ($count + 1) : $slug;

        // Upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();

        return back()->with('success', 'Đã xóa');
    }
}