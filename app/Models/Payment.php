<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id', 'student_id', 'fee_structure_id', 'invoice_number',
        'amount', 'discount', 'paid_amount', 'balance', 'status',
        'payment_method', 'transaction_id', 'due_date', 'paid_date',
        'notes', 'received_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2', 'discount' => 'decimal:2',
        'paid_amount' => 'decimal:2', 'balance' => 'decimal:2',
        'due_date' => 'date', 'paid_date' => 'date',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function feeStructure() { return $this->belongsTo(FeeStructure::class); }
    public function installments() { return $this->hasMany(PaymentInstallment::class); }
    public function receivedBy() { return $this->belongsTo(User::class, 'received_by'); }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($payment) {
            if (!$payment->invoice_number) {
                $payment->invoice_number = 'INV-' . date('Y') . '-' . str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
            }
            $payment->balance = $payment->amount - $payment->discount - $payment->paid_amount;
        });
    }
}
