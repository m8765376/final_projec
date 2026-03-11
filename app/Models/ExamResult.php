<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'total_score',
        'correct_answers',
        'wrong_answers',
        'unanswered',
        'time_taken_seconds',
        'status',
        'attempt_number',
    ];

    protected function casts(): array
    {
        return [
            'total_score' => 'decimal:2',
        ];
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function isPassed(): bool
    {
        return $this->total_score >= $this->exam->passing_marks;
    }

    public function getPercentageAttribute(): float
    {
        return $this->exam->total_marks > 0
            ? round(($this->total_score / $this->exam->total_marks) * 100, 2)
            : 0;
    }
}
