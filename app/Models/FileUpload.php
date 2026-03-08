<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'uploaded_by', 'original_name', 'file_path',
        'file_type', 'file_size', 'uploadable_type', 'uploadable_id',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function uploadable() { return $this->morphTo(); }
}
