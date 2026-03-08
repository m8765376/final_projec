<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HonorStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'student_id', 'class_id', 'academic_year_id',
        'term', 'rank', 'average_score', 'gpa', 'certificate_id',
    ];

    protected $casts = ['average_score' => 'decimal:2', 'gpa' => 'decimal:2'];

    public function school() { return $this->belongsTo(School::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function certificate() { return $this->belongsTo(Certificate::class); }
}
