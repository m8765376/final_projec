<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'student_id', 'academic_year_id', 'type', 'title',
        'description', 'certificate_number', 'file_path', 'gpa', 'rank',
        'issue_date', 'issued_by',
    ];

    protected $casts = ['issue_date' => 'date', 'gpa' => 'decimal:2'];

    public function school() { return $this->belongsTo(School::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function issuer() { return $this->belongsTo(User::class, 'issued_by'); }
}
