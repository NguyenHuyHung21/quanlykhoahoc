<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Course;;

class LessonController extends Controller
{
    public function index($course_id)
    {
        $lessons = Lesson::where('course_id', $course_id)
            ->orderBy('order', 'asc')
            ->get();

        return view('lessons.index', compact('lessons'));
    }

    public function store(Request $request)
    {
        Lesson::create($request->all());
        return back()->with('success', 'Thêm bài học thành công');
    }

    public function destroy($id)
    {
        Lesson::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa');
    }
}