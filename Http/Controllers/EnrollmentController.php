<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Student;

class EnrollmentController extends Controller
{
    public function store(Request $request)
    {
        $student = Student::firstOrCreate([
            'email' => $request->email
        ], [
            'name' => $request->name
        ]);

        Enrollment::create([
            'course_id' => $request->course_id,
            'student_id' => $student->id
        ]);

        return back()->with('success', 'Đăng ký thành công');
    }
}