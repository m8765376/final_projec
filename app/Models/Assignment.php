<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id', 'title',
        'description', 'file_path', 'max_score', 'due_date', 'status',
    ];

    protected $casts = ['due_date' => 'datetime', 'max_score' => 'decimal:2'];

    public function school() { return $this->belongsTo(School::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }

    public function isOverdue(): bool { return now()->isAfter($this->due_date); }
    public function submissionRate(): float
    {
        $total = $this->class_->students()->count();
        return $total > 0 ? round(($this->submissions()->count() / $total) * 100, 2) : 0;
    }
}
