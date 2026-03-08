<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'name_en', 'code', 'logo', 'description', 'email', 'phone',
        'website', 'address', 'city', 'country', 'type', 'subscription_plan',
        'subscription_start', 'subscription_end', 'is_active', 'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'subscription_start' => 'date',
        'subscription_end' => 'date',
        'settings' => 'array',
    ];

    public function branches() { return $this->hasMany(Branch::class); }
    public function users() { return $this->hasMany(User::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function teachers() { return $this->hasMany(Teacher::class); }
    public function classes() { return $this->hasMany(SchoolClass::class); }
    public function subjects() { return $this->hasMany(Subject::class); }
    public function academicYears() { return $this->hasMany(AcademicYear::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function announcements() { return $this->hasMany(Announcement::class); }
    public function activities() { return $this->hasMany(Activity::class); }

    public function currentAcademicYear()
    {
        return $this->hasOne(AcademicYear::class)->where('is_current', true);
    }

    public function isSubscriptionActive(): bool
    {
        return $this->is_active && (!$this->subscription_end || $this->subscription_end->isFuture());
    }
}
