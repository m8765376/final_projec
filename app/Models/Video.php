<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'subject_id', 'class_id', 'teacher_id', 'title',
        'description', 'video_url', 'thumbnail', 'duration_minutes',
        'views_count', 'is_published',
    ];

    protected $casts = ['is_published' => 'boolean'];

    public function school() { return $this->belongsTo(School::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
