@extends('layouts.app')
@section('title', 'Payment Details')
@section('page-title', 'Invoice: ' . $payment->invoice_number)
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
        <div class="grid grid-cols-2 gap-6 text-sm">
            <div><dt class="text-gray-500">Student</dt><dd class="text-gray-800 font-medium">{{ $payment->student->user->name ?? 'N/A' }}</dd></div>
            <div><dt class="text-gray-500">Invoice #</dt><dd class="text-gray-800 font-medium">{{ $payment->invoice_number }}</dd></div>
            <div><dt class="text-gray-500">Amount</dt><dd class="text-gray-800 font-medium">{{ number_format($payment->amount, 2) }} SAR</dd></div>
            <div><dt class="text-gray-500">Paid</dt><dd class="text-green-600 font-medium">{{ number_format($payment->paid_amount, 2) }} SAR</dd></div>
            <div><dt class="text-gray-500">Discount</dt><dd class="text-gray-800">{{ number_format($payment->discount, 2) }} SAR</dd></div>
            <div><dt class="text-gray-500">Balance</dt><dd class="text-red-600 font-medium">{{ number_format($payment->balance, 2) }} SAR</dd></div>
            <div><dt class="text-gray-500">Status</dt><dd><span class="px-2 py-0.5 text-xs rounded-full {{ $payment->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($payment->status) }}</span></dd></div>
            <div><dt class="text-gray-500">Due Date</dt><dd class="text-gray-800">{{ $payment->due_date?->format('M d, Y') ?? 'N/A' }}</dd></div>
        </div>
    </div>

    @if($payment->status !== 'paid')
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Record Payment</h3>
        <form method="POST" action="{{ route('payments.record', $payment) }}" class="flex gap-4">
            @csrf
            <input type="number" name="amount" step="0.01" min="0.01" placeholder="Amount" required class="flex-1 px-4 py-2 border border-gray-200 rounded-xl">
            <select name="payment_method" class="px-4 py-2 border border-gray-200 rounded-xl"><option value="cash">Cash</option><option value="bank_transfer">Bank Transfer</option><option value="card">Card</option></select>
            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 font-medium">Record</button>
        </form>
    </div>
    @endif
</div>
@endsection
