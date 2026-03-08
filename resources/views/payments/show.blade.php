@extends('layouts.app')
@section('title', 'تفاصيل الفاتورة')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between"><h5 class="mb-0">فاتورة: {{ $payment->invoice_number }}</h5>@php $colors = ['pending'=>'warning','partial'=>'info','paid'=>'success','overdue'=>'danger']; @endphp<span class="badge bg-{{ $colors[$payment->status] ?? 'secondary' }} fs-6">{{ $payment->status }}</span></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><strong>الطالب:</strong> {{ $payment->student->user->name ?? '-' }}</div>
                    <div class="col-md-6"><strong>رقم الطالب:</strong> {{ $payment->student->student_id ?? '-' }}</div>
                    <div class="col-md-4"><strong>المبلغ:</strong> {{ number_format($payment->amount, 2) }} ر.س</div>
                    <div class="col-md-4"><strong>الخصم:</strong> {{ number_format($payment->discount, 2) }} ر.س</div>
                    <div class="col-md-4"><strong>المتبقي:</strong> <span class="text-danger fw-bold">{{ number_format($payment->balance, 2) }} ر.س</span></div>
                    <div class="col-md-6"><strong>تاريخ الاستحقاق:</strong> {{ $payment->due_date->format('Y/m/d') }}</div>
                    <div class="col-md-6"><strong>تاريخ الدفع:</strong> {{ $payment->paid_date?->format('Y/m/d') ?? '-' }}</div>
                </div>
                @if($payment->notes)<div class="mt-3"><strong>ملاحظات:</strong> {{ $payment->notes }}</div>@endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        @if($payment->status != 'paid' && $payment->status != 'cancelled')
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-credit-card"></i> تسجيل دفعة</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('payments.pay', $payment) }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">المبلغ</label><input type="number" name="paid_amount" class="form-control" step="0.01" max="{{ $payment->balance }}" required></div>
                    <div class="mb-3"><label class="form-label">طريقة الدفع</label><select name="payment_method" class="form-select" required><option value="cash">نقدي</option><option value="bank_transfer">تحويل بنكي</option><option value="card">بطاقة</option><option value="online">إلكتروني</option></select></div>
                    <div class="mb-3"><label class="form-label">رقم العملية</label><input type="text" name="transaction_id" class="form-control"></div>
                    <button type="submit" class="btn btn-success w-100"><i class="fas fa-check"></i> تسجيل الدفعة</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
