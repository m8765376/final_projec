@extends('layouts.app')
@section('title', 'New Payment')
@section('page-title', 'Create Invoice')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Student *</label><select name="student_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->user->name }} ({{ $s->student_id }})</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Fee Structure</label><select name="fee_structure_id" class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($feeStructures as $fs)<option value="{{ $fs->id }}">{{ $fs->name }} - {{ number_format($fs->amount) }} SAR</option>@endforeach</select></div>
                <div class="grid grid-cols-3 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Amount *</label><input type="number" name="amount" step="0.01" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Paid Amount</label><input type="number" name="paid_amount" step="0.01" value="0" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Discount</label><input type="number" name="discount" step="0.01" value="0" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label><select name="payment_method" class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option><option value="cash">Cash</option><option value="bank_transfer">Bank Transfer</option><option value="card">Card</option><option value="online">Online</option></select></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label><input type="date" name="due_date" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Notes</label><textarea name="notes" rows="2" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('payments.index') }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Create Invoice</button>
            </div>
        </form>
    </div>
</div>
@endsection
