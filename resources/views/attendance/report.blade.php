@extends('layouts.app')
@section('title', 'تقرير الحضور')

@section('content')
<h4 class="mb-4"><i class="fas fa-chart-bar"></i> تقرير الحضور</h4>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3"><select name="class_id" class="form-select" required><option value="">اختر الفصل</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><select name="month" class="form-select" required>@for($m=1;$m<=12;$m++)<option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>شهر {{ $m }}</option>@endfor</select></div>
            <div class="col-md-3"><input type="number" name="year" class="form-control" value="{{ request('year', date('Y')) }}" placeholder="السنة"></div>
            <div class="col-md-3"><button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button></div>
        </form>
    </div>
</div>

@if(!empty($stats))
<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>الطالب</th><th>حاضر</th><th>غائب</th><th>متأخر</th><th>مستأذن</th><th>نسبة الحضور</th></tr></thead>
            <tbody>
                @foreach($stats as $studentId => $records)
                @php
                    $present = $records->where('status', 'present')->first()->count ?? 0;
                    $absent = $records->where('status', 'absent')->first()->count ?? 0;
                    $late = $records->where('status', 'late')->first()->count ?? 0;
                    $excused = $records->where('status', 'excused')->first()->count ?? 0;
                    $total = $present + $absent + $late + $excused;
                    $rate = $total > 0 ? round(($present + $late) / $total * 100) : 0;
                @endphp
                <tr>
                    <td>{{ $records->first()->student->user->name ?? '-' }}</td>
                    <td><span class="badge badge-present">{{ $present }}</span></td>
                    <td><span class="badge badge-absent">{{ $absent }}</span></td>
                    <td><span class="badge badge-late">{{ $late }}</span></td>
                    <td><span class="badge badge-excused">{{ $excused }}</span></td>
                    <td>
                        <div class="progress" style="height:20px"><div class="progress-bar bg-{{ $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger') }}" style="width:{{ $rate }}%">{{ $rate }}%</div></div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
