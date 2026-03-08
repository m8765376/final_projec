<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'name', 'code', 'description', 'credit_hours', 'type', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function school() { return $this->belongsTo(School::class); }
    public function classes() { return $this->belongsToMany(SchoolClass::class, 'class_subject', 'subject_id', 'class_id')->withPivot('teacher_id', 'schedule')->withTimestamps(); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function exams() { return $this->hasMany(Exam::class); }
    public function videos() { return $this->hasMany(Video::class); }
}
