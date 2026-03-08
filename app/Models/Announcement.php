<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'branch_id', 'user_id', 'title', 'content', 'image',
        'target_audience', 'is_published', 'publish_date', 'expire_date', 'priority',
    ];

    protected $casts = [
        'target_audience' => 'array', 'is_published' => 'boolean',
        'publish_date' => 'datetime', 'expire_date' => 'datetime',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function author() { return $this->belongsTo(User::class, 'user_id'); }
}
