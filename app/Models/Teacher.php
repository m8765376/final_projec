<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'school_id', 'branch_id', 'employee_id', 'qualification',
        'specialization', 'joining_date', 'salary', 'experience_years', 'bio', 'status',
    ];

    protected $casts = ['joining_date' => 'date', 'salary' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function school() { return $this->belongsTo(School::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function homeClasses() { return $this->hasMany(SchoolClass::class, 'teacher_id', 'user_id'); }
    public function assignments() { return $this->hasMany(Assignment::class, 'teacher_id', 'user_id'); }
    public function exams() { return $this->hasMany(Exam::class, 'teacher_id', 'user_id'); }
    public function videos() { return $this->hasMany(Video::class, 'teacher_id', 'user_id'); }
    public function liveClasses() { return $this->hasMany(LiveClass::class, 'teacher_id', 'user_id'); }
}
