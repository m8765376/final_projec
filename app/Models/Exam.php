<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id', 'title', 'description',
        'type', 'total_marks', 'passing_marks', 'duration_minutes', 'start_time',
        'end_time', 'is_published', 'auto_grade', 'show_results', 'shuffle_questions', 'max_attempts',
    ];

    protected $casts = [
        'start_time' => 'datetime', 'end_time' => 'datetime',
        'is_published' => 'boolean', 'auto_grade' => 'boolean',
        'show_results' => 'boolean', 'shuffle_questions' => 'boolean',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function questions() { return $this->hasMany(ExamQuestion::class); }
    public function attempts() { return $this->hasMany(ExamAttempt::class); }

    public function isActive(): bool
    {
        return $this->is_published && now()->between($this->start_time, $this->end_time);
    }
}
