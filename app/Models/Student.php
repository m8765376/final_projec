<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'school_id',
        'branch_id',
        'class_id',
        'parent_id',
        'student_id',
        'national_id',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'admission_date',
        'previous_school',
        'status',
        'qr_code',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function parent()
    {
        return $this->belongsTo(ParentModel::class, 'parent_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function assignments()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function examResults()
    {
        return $this->hasMany(ExamResult::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function honorRecords()
    {
        return $this->hasMany(HonorStudent::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function getNameAttribute(): string
    {
        return $this->user->name ?? '';
    }

    public function calculateGPA(?int $academicYearId = null): float
    {
        $query = $this->grades();
        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }
        $grades = $query->get();
        if ($grades->isEmpty()) {
            return 0;
        }
        $totalWeighted = $grades->sum(fn ($g) => ($g->score / $g->max_score) * 100);
        return round($totalWeighted / $grades->count(), 2);
    }

    public function getAttendanceRate(?string $startDate = null, ?string $endDate = null): float
    {
        $query = $this->attendances();
        if ($startDate) $query->where('date', '>=', $startDate);
        if ($endDate) $query->where('date', '<=', $endDate);

        $total = $query->count();
        if ($total === 0) return 100;

        $present = (clone $query)->whereIn('status', ['present', 'late'])->count();
        return round(($present / $total) * 100, 2);
    }
}
