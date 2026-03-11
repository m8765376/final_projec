<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Support\Collection;

class PaymentService
{
    public function createPayment(array $data): Payment
    {
        $data['invoice_number'] = Payment::generateInvoiceNumber();
        $data['balance'] = $data['amount'] - ($data['discount'] ?? 0) - ($data['paid_amount'] ?? 0);

        if ($data['balance'] <= 0) {
            $data['status'] = 'paid';
            $data['paid_date'] = now();
            $data['balance'] = 0;
        } elseif (($data['paid_amount'] ?? 0) > 0) {
            $data['status'] = 'partial';
        }

        return Payment::create($data);
    }

    public function recordPayment(Payment $payment, float $amount, ?string $method = null): Payment
    {
        $newPaidAmount = $payment->paid_amount + $amount;
        $newBalance = $payment->amount - $payment->discount - $newPaidAmount;

        $status = $newBalance <= 0 ? 'paid' : 'partial';

        $payment->update([
            'paid_amount' => $newPaidAmount,
            'balance' => max(0, $newBalance),
            'status' => $status,
            'payment_method' => $method ?? $payment->payment_method,
            'paid_date' => $status === 'paid' ? now() : $payment->paid_date,
        ]);

        return $payment->fresh();
    }

    public function getStudentPayments(Student $student): Collection
    {
        return $student->payments()->with('feeStructure')->latest()->get();
    }

    public function getPaymentStats(int $schoolId): array
    {
        $payments = Payment::where('school_id', $schoolId);

        return [
            'total_invoiced' => (clone $payments)->sum('amount'),
            'total_collected' => (clone $payments)->sum('paid_amount'),
            'total_pending' => (clone $payments)->where('status', 'pending')->sum('balance'),
            'total_overdue' => (clone $payments)->where('status', 'overdue')->sum('balance'),
            'payment_count' => (clone $payments)->count(),
            'paid_count' => (clone $payments)->where('status', 'paid')->count(),
        ];
    }
}
