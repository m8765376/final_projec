<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id', 'amount', 'due_date', 'paid_date',
        'status', 'payment_method', 'receipt_number',
    ];

    protected $casts = ['amount' => 'decimal:2', 'due_date' => 'date', 'paid_date' => 'date'];

    public function payment() { return $this->belongsTo(Payment::class); }
}
