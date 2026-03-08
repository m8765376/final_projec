<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'title', 'description', 'type', 'date',
        'start_time', 'end_time', 'location', 'image', 'organized_by', 'is_active',
    ];

    protected $casts = ['date' => 'date', 'is_active' => 'boolean'];

    public function school() { return $this->belongsTo(School::class); }
    public function organizer() { return $this->belongsTo(User::class, 'organized_by'); }
    public function participants() { return $this->belongsToMany(User::class, 'activity_participants')->withPivot('role')->withTimestamps(); }
}
