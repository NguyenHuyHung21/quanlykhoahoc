<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\Student;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    // Cho phép insert dữ liệu
    protected $fillable = [
        'name',
        'slug',
        'price',
        'description',
        'image',
        'status',
        'total_lessons' // thêm dòng này
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // 1 Course → nhiều Lesson
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // 1 Course → nhiều Enrollment
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Course ↔ Student (Many-to-Many qua enrollments)
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (PHẦN NÂNG CAO)
    |--------------------------------------------------------------------------
    */

    // Lấy khóa học đã publish
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Lọc theo khoảng giá
    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }
}