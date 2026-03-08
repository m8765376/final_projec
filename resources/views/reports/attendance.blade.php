@extends('layouts.app')
@section('title', 'تقرير الحضور')

@section('content')
<h4 class="mb-4"><i class="fas fa-clipboard-check"></i> تقرير الحضور</h4>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4"><select name="class_id" class="form-select" required><option value="">اختر الفصل</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><select name="month" class="form-select" required>@for($m=1;$m<=12;$m++)<option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>شهر {{ $m }}</option>@endfor</select></div>
            <div class="col-md-4"><button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button></div>
        </form>
    </div>
</div>

@if(!empty($data))
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card"><div class="card-body"><canvas id="attendanceChart" height="300"></canvas></div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <table class="table"><thead><tr><th>الحالة</th><th>العدد</th></tr></thead><tbody>
                @foreach(['present'=>'حاضر','absent'=>'غائب','late'=>'متأخر','excused'=>'مستأذن'] as $k=>$v)
                <tr><td>{{ $v }}</td><td>{{ $data[$k] ?? 0 }}</td></tr>
                @endforeach
            </tbody></table>
        </div></div>
    </div>
</div>
@push('scripts')
<script>
new Chart(document.getElementById('attendanceChart'), {
    type: 'pie',
    data: {
        labels: ['حاضر','غائب','متأخر','مستأذن'],
        datasets: [{ data: [{{ $data['present'] ?? 0 }},{{ $data['absent'] ?? 0 }},{{ $data['late'] ?? 0 }},{{ $data['excused'] ?? 0 }}], backgroundColor: ['#10b981','#ef4444','#f59e0b','#3b82f6'] }]
    },
    options: { responsive: true }
});
</script>
@endpush
@endif
@endsection
