<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'name', 'code', 'phone', 'email', 'address', 'city',
        'manager_name', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function school() { return $this->belongsTo(School::class); }
    public function users() { return $this->hasMany(User::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function teachers() { return $this->hasMany(Teacher::class); }
    public function classes() { return $this->hasMany(SchoolClass::class); }
}
