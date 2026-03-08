<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'school_id', 'branch_id', 'name', 'email', 'password', 'phone',
        'avatar', 'user_type', 'gender', 'date_of_birth', 'address',
        'national_id', 'is_active', 'last_login_at', 'last_login_ip', 'locale',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'date_of_birth' => 'date',
        'last_login_at' => 'datetime',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function student() { return $this->hasOne(Student::class); }
    public function teacher() { return $this->hasOne(Teacher::class); }
    public function parentProfile() { return $this->hasOne(StudentParent::class); }
    public function sentMessages() { return $this->hasMany(Message::class, 'sender_id'); }
    public function receivedMessages() { return $this->hasMany(Message::class, 'receiver_id'); }
    public function notifications() { return $this->hasMany(Notification::class); }

    public function isSuperAdmin(): bool { return $this->user_type === 'super_admin'; }
    public function isSchoolAdmin(): bool { return $this->user_type === 'school_admin'; }
    public function isBranchAdmin(): bool { return $this->user_type === 'branch_admin'; }
    public function isTeacher(): bool { return $this->user_type === 'teacher'; }
    public function isStudent(): bool { return $this->user_type === 'student'; }
    public function isParent(): bool { return $this->user_type === 'parent'; }

    public function unreadNotifications()
    {
        return $this->notifications()->where('is_read', false);
    }

    public function unreadMessages()
    {
        return $this->receivedMessages()->where('is_read', false);
    }
}
