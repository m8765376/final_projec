<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentParent extends Model
{
    use HasFactory;

    protected $table = 'student_parent';

    protected $fillable = ['user_id', 'school_id', 'occupation', 'relationship', 'emergency_phone'];

    public function user() { return $this->belongsTo(User::class); }
    public function school() { return $this->belongsTo(School::class); }
    public function students() { return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id'); }
}
