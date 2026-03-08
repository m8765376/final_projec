<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'school_id', 'branch_id', 'class_id', 'student_id',
        'admission_number', 'admission_date', 'blood_group', 'medical_notes',
        'previous_school', 'qr_code', 'status',
    ];

    protected $casts = ['admission_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function school() { return $this->belongsTo(School::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function parents() { return $this->belongsToMany(StudentParent::class, 'parent_student', 'student_id', 'parent_id'); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function honorRecords() { return $this->hasMany(HonorStudent::class); }
    public function examAttempts() { return $this->hasMany(ExamAttempt::class); }
    public function assignmentSubmissions() { return $this->hasMany(AssignmentSubmission::class); }

    public function getAverageScore(string $term = null): float
    {
        $query = $this->grades();
        if ($term) $query->where('term', $term);
        return round($query->avg('total_score') ?? 0, 2);
    }

    public function getAttendanceRate(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) return 0;
        $present = $this->attendances()->where('status', 'present')->count();
        return round(($present / $total) * 100, 2);
    }
}
