<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Enrollment;
use App\Models\Course;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // 1 Student → nhiều Enrollment
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Student ↔ Course (Many-to-Many)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}