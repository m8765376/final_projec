@extends('layouts.app')
@section('title', 'تقرير الطلاب')

@section('content')
<h4 class="mb-4"><i class="fas fa-users"></i> تقرير الطلاب</h4>

<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="stat-card text-center"><div class="stat-value text-primary">{{ $data['totalActive'] }}</div><div class="stat-label">إجمالي الطلاب النشطين</div></div></div>
    <div class="col-md-4"><div class="stat-card text-center"><div class="stat-value text-info">{{ $data['byGender']['male'] ?? 0 }}</div><div class="stat-label">ذكور</div></div></div>
    <div class="col-md-4"><div class="stat-card text-center"><div class="stat-value text-danger">{{ $data['byGender']['female'] ?? 0 }}</div><div class="stat-label">إناث</div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card"><div class="card-header"><h6 class="mb-0">التوزيع حسب الجنس</h6></div><div class="card-body"><canvas id="genderChart" height="250"></canvas></div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header"><h6 class="mb-0">التوزيع حسب الفصل</h6></div><div class="card-body"><canvas id="classChart" height="250"></canvas></div></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('genderChart'), {
    type: 'doughnut',
    data: { labels: ['ذكور','إناث'], datasets: [{ data: [{{ $data['byGender']['male'] ?? 0 }}, {{ $data['byGender']['female'] ?? 0 }}], backgroundColor: ['#3b82f6','#ec4899'] }] }
});

const classData = @json($data['byClass']);
new Chart(document.getElementById('classChart'), {
    type: 'bar',
    data: {
        labels: classData.map(c => c.class_ ? c.class_.name : 'بدون فصل'),
        datasets: [{ label: 'عدد الطلاب', data: classData.map(c => c.count), backgroundColor: '#4f46e5', borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endpush
