@extends('layouts.app')
@section('title', 'التقرير المالي')

@section('content')
<h4 class="mb-4"><i class="fas fa-money-bill-wave"></i> التقرير المالي</h4>

<div class="row g-4 mb-4">
    <div class="col-md-6"><div class="stat-card"><div class="stat-value text-success">{{ number_format($data['totalRevenue']) }} <small>ر.س</small></div><div class="stat-label">إجمالي المحصّل</div></div></div>
    <div class="col-md-6"><div class="stat-card"><div class="stat-value text-danger">{{ number_format($data['totalPending']) }} <small>ر.س</small></div><div class="stat-label">إجمالي المعلّق</div></div></div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6 class="mb-0">الإيرادات الشهرية</h6></div>
    <div class="card-body"><canvas id="revenueChart" height="300"></canvas></div>
</div>

<div class="card">
    <div class="card-header"><h6 class="mb-0">توزيع حالات الفواتير</h6></div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>الحالة</th><th>العدد</th><th>الإجمالي</th></tr></thead>
            <tbody>
                @foreach($data['statusBreakdown'] as $item)
                <tr><td>{{ $item['status'] }}</td><td>{{ $item['count'] }}</td><td>{{ number_format($item['total'], 2) }} ر.س</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const months = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const rev = @json($data['monthlyRevenue']);
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{ label: 'الإيرادات', data: months.map((_, i) => rev[i+1] || 0), borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,0.1)', fill: true, tension: 0.4 }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush
