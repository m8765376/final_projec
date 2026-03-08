<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'student_id', 'class_id', 'date', 'status',
        'check_in_time', 'check_out_time', 'method', 'notes', 'recorded_by',
    ];

    protected $casts = ['date' => 'date'];

    public function school() { return $this->belongsTo(School::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function class_() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
