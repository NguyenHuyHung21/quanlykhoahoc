<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'content',
        'video_url',
        'order'
    ];

    protected $attributes = [
        'order' => 0
    ];

    // Lesson thuộc về Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Scope sắp xếp
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}