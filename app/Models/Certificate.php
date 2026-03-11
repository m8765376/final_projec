<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'student_id',
        'honor_student_id',
        'certificate_number',
        'type',
        'title',
        'description',
        'file_path',
        'issue_date',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
        ];
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function honorStudent()
    {
        return $this->belongsTo(HonorStudent::class);
    }

    public static function generateCertificateNumber(): string
    {
        $prefix = 'CERT-' . date('Y');
        $last = static::where('certificate_number', 'like', $prefix . '%')
            ->orderBy('certificate_number', 'desc')
            ->first();

        if ($last) {
            $lastNum = (int) substr($last->certificate_number, -6);
            return $prefix . '-' . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);
        }

        return $prefix . '-000001';
    }
}
