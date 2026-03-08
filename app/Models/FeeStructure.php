<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'academic_year_id', 'name', 'grade_level',
        'amount', 'frequency', 'description', 'is_active',
    ];

    protected $casts = ['amount' => 'decimal:2', 'is_active' => 'boolean'];

    public function school() { return $this->belongsTo(School::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
