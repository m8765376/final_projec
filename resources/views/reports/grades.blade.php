@extends('layouts.app')
@section('title', 'تقرير الدرجات')

@section('content')
<h4 class="mb-4"><i class="fas fa-chart-line"></i> تقرير الدرجات</h4>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6"><select name="class_id" class="form-select" required><option value="">اختر الفصل</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-6"><button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button></div>
        </form>
    </div>
</div>

@if(!empty($data))
<div class="card"><div class="card-body"><canvas id="gradeChart" height="300"></canvas></div></div>
@push('scripts')
<script>
new Chart(document.getElementById('gradeChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($data)) !!},
        datasets: [{ label: 'عدد الطلاب', data: {!! json_encode(array_values($data)) !!}, backgroundColor: '#4f46e5', borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endpush
@endif
@endsection
