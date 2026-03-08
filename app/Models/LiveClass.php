<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id', 'title',
        'description', 'meeting_url', 'meeting_id', 'password', 'start_time',
        'end_time', 'status', 'attendees_count', 'recording_url',
    ];

    protected $casts = ['start_time' => 'datetime', 'end_time' => 'datetime'];

    public function school() { return $this->belongsTo(School::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
