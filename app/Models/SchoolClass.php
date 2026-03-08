<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'school_id', 'branch_id', 'academic_year_id', 'name', 'grade_level',
        'section', 'capacity', 'room_number', 'teacher_id', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function school() { return $this->belongsTo(School::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function homeTeacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function students() { return $this->hasMany(Student::class, 'class_id'); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'class_subject')->withPivot('teacher_id', 'schedule')->withTimestamps(); }
    public function attendances() { return $this->hasMany(Attendance::class, 'class_id'); }
    public function assignments() { return $this->hasMany(Assignment::class, 'class_id'); }
    public function exams() { return $this->hasMany(Exam::class, 'class_id'); }
    public function grades() { return $this->hasMany(Grade::class, 'class_id'); }

    public function studentsCount(): int
    {
        return $this->students()->count();
    }
}
