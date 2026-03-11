@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payments')
@section('content')
@include('components.table-header', ['title' => 'Payments', 'createRoute' => route('payments.create'), 'createLabel' => 'New Invoice'])

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border"><p class="text-xs text-gray-500">Total Invoiced</p><p class="text-xl font-bold text-gray-800">{{ number_format($stats['total_invoiced'], 0) }} SAR</p></div>
    <div class="bg-green-50 rounded-xl p-4"><p class="text-xs text-green-600">Collected</p><p class="text-xl font-bold text-green-700">{{ number_format($stats['total_collected'], 0) }} SAR</p></div>
    <div class="bg-yellow-50 rounded-xl p-4"><p class="text-xs text-yellow-600">Pending</p><p class="text-xl font-bold text-yellow-700">{{ number_format($stats['total_pending'], 0) }} SAR</p></div>
    <div class="bg-red-50 rounded-xl p-4"><p class="text-xs text-red-600">Overdue</p><p class="text-xl font-bold text-red-700">{{ number_format($stats['total_overdue'], 0) }} SAR</p></div>
</div>

<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50"><tr><th class="text-left px-6 py-3 font-medium text-gray-500">Invoice</th><th class="text-left px-6 py-3 font-medium text-gray-500">Student</th><th class="text-left px-6 py-3 font-medium text-gray-500">Amount</th><th class="text-left px-6 py-3 font-medium text-gray-500">Paid</th><th class="text-left px-6 py-3 font-medium text-gray-500">Status</th><th class="text-right px-6 py-3 font-medium text-gray-500">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payments as $payment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $payment->invoice_number }}</td>
                    <td class="px-6 py-4">{{ $payment->student->user->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">{{ number_format($payment->amount, 2) }} SAR</td>
                    <td class="px-6 py-4">{{ number_format($payment->paid_amount, 2) }} SAR</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full {{ $payment->status === 'paid' ? 'bg-green-100 text-green-700' : ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ ucfirst($payment->status) }}</span></td>
                    <td class="px-6 py-4 text-right"><a href="{{ route('payments.show', $payment) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No payments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())<div class="px-6 py-4 border-t">{{ $payments->links() }}</div>@endif
</div>
@endsection
