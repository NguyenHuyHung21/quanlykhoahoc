<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\Student;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id'
    ];

    // Enrollment thuộc về Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Enrollment thuộc về Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Scope: lọc theo khóa học
    public function scopeByCourse($query, $course_id)
    {
        return $query->where('course_id', $course_id);
    }

    // Ngăn đăng ký trùng
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($enrollment) {
            $exists = self::where('course_id', $enrollment->course_id)
                ->where('student_id', $enrollment->student_id)
                ->exists();

            if ($exists) {
                throw new \Exception('Học viên đã đăng ký khóa học này');
            }
        });
    }
}