<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAnswer extends Model
{
    use HasFactory;

    protected $fillable = ['attempt_id', 'question_id', 'answer', 'is_correct', 'score', 'feedback'];

    protected $casts = ['is_correct' => 'boolean', 'score' => 'decimal:2'];

    public function attempt() { return $this->belongsTo(ExamAttempt::class, 'attempt_id'); }
    public function question() { return $this->belongsTo(ExamQuestion::class, 'question_id'); }
}
