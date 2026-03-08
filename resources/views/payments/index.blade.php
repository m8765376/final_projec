@extends('layouts.app')
@section('title', 'الرسوم والمدفوعات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-money-bill-wave"></i> الرسوم والمدفوعات</h4>
    <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> فاتورة جديدة</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-primary">{{ number_format($stats['total']) }}</div><div class="stat-label">إجمالي الرسوم</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-success">{{ number_format($stats['paid']) }}</div><div class="stat-label">المحصّل</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning">{{ number_format($stats['pending']) }}</div><div class="stat-label">المعلّق</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value text-danger">{{ number_format($stats['overdue']) }}</div><div class="stat-label">المتأخر</div></div></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>رقم الفاتورة</th><th>الطالب</th><th>المبلغ</th><th>المدفوع</th><th>المتبقي</th><th>الحالة</th><th>تاريخ الاستحقاق</th><th>إجراءات</th></tr></thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td><code>{{ $payment->invoice_number }}</code></td>
                    <td>{{ $payment->student->user->name ?? '-' }}</td>
                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td class="text-success">{{ number_format($payment->paid_amount, 2) }}</td>
                    <td class="text-danger">{{ number_format($payment->balance, 2) }}</td>
                    <td>
                        @php $colors = ['pending'=>'warning','partial'=>'info','paid'=>'success','overdue'=>'danger','cancelled'=>'secondary']; $labels = ['pending'=>'معلق','partial'=>'جزئي','paid'=>'مدفوع','overdue'=>'متأخر','cancelled'=>'ملغي']; @endphp
                        <span class="badge bg-{{ $colors[$payment->status] ?? 'secondary' }}">{{ $labels[$payment->status] ?? $payment->status }}</span>
                    </td>
                    <td>{{ $payment->due_date->format('Y/m/d') }}</td>
                    <td>
                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">لا توجد فواتير</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())<div class="card-footer">{{ $payments->withQueryString()->links() }}</div>@endif
</div>
@endsection
