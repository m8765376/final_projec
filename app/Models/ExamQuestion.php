<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id', 'type', 'question', 'question_image', 'options',
        'correct_answer', 'marks', 'explanation', 'order',
    ];

    protected $casts = ['options' => 'array', 'marks' => 'decimal:2'];

    public function exam() { return $this->belongsTo(Exam::class); }
    public function answers() { return $this->hasMany(ExamAnswer::class, 'question_id'); }
}
