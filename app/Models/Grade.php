<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'student_id', 'class_id', 'subject_id', 'academic_year_id',
        'term', 'midterm_score', 'final_score', 'homework_score', 'participation_score',
        'total_score', 'grade_letter', 'gpa', 'remarks', 'graded_by',
    ];

    protected $casts = [
        'midterm_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'homework_score' => 'decimal:2',
        'participation_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'gpa' => 'decimal:2',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function gradedBy() { return $this->belongsTo(User::class, 'graded_by'); }

    public function calculateTotal(): float
    {
        $this->total_score = ($this->midterm_score ?? 0) + ($this->final_score ?? 0)
            + ($this->homework_score ?? 0) + ($this->participation_score ?? 0);
        return $this->total_score;
    }

    public function calculateGradeLetter(): string
    {
        $score = $this->total_score;
        if ($score >= 95) return 'A+';
        if ($score >= 90) return 'A';
        if ($score >= 85) return 'B+';
        if ($score >= 80) return 'B';
        if ($score >= 75) return 'C+';
        if ($score >= 70) return 'C';
        if ($score >= 65) return 'D+';
        if ($score >= 60) return 'D';
        return 'F';
    }
}
