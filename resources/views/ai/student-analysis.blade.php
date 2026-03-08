@extends('layouts.app')
@section('title', 'تحليل أداء الطالب')

@section('content')
<h4 class="mb-4"><i class="fas fa-chart-pie"></i> تحليل أداء: {{ $student->user->name }}</h4>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-{{ $analysis['overall_status'] == 'excellent' ? 'success' : ($analysis['overall_status'] == 'good' ? 'primary' : ($analysis['overall_status'] == 'needs_attention' ? 'danger' : 'warning')) }}">{{ ['excellent'=>'ممتاز','good'=>'جيد','average'=>'متوسط','needs_attention'=>'يحتاج متابعة'][$analysis['overall_status']] }}</div><div class="stat-label">التقييم العام</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-primary">{{ $analysis['average_score'] }}%</div><div class="stat-label">المعدل</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-success">{{ $analysis['attendance_rate'] }}%</div><div class="stat-label">الحضور</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-info">{{ count($analysis['subject_performance']) }}</div><div class="stat-label">المواد</div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card h-100"><div class="card-header"><h6 class="mb-0"><i class="fas fa-book"></i> أداء المواد</h6></div>
            <div class="card-body p-0">
                <table class="table mb-0"><thead><tr><th>المادة</th><th>المعدل</th><th>الاتجاه</th></tr></thead><tbody>
                    @foreach($analysis['subject_performance'] as $sp)
                    <tr>
                        <td>{{ $sp['subject'] }}</td>
                        <td><div class="progress" style="height:20px"><div class="progress-bar bg-{{ $sp['average'] >= 80 ? 'success' : ($sp['average'] >= 60 ? 'warning' : 'danger') }}" style="width:{{ $sp['average'] }}%">{{ $sp['average'] }}%</div></div></td>
                        <td>@if($sp['trend']=='improving')<span class="text-success"><i class="fas fa-arrow-up"></i> تحسن</span>@elseif($sp['trend']=='declining')<span class="text-danger"><i class="fas fa-arrow-down"></i> تراجع</span>@else<span class="text-muted"><i class="fas fa-minus"></i> مستقر</span>@endif</td>
                    </tr>
                    @endforeach
                </tbody></table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100 mb-4"><div class="card-header bg-success text-white"><h6 class="mb-0"><i class="fas fa-thumbs-up"></i> نقاط القوة</h6></div>
            <div class="card-body">@if(!empty($analysis['strengths']))<ul>@foreach($analysis['strengths'] as $s)<li>{{ $s }}</li>@endforeach</ul>@else<p class="text-muted">لا توجد مواد بمعدل ممتاز</p>@endif</div>
        </div>
        <div class="card h-100"><div class="card-header bg-danger text-white"><h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> نقاط الضعف</h6></div>
            <div class="card-body">@if(!empty($analysis['weaknesses']))<ul>@foreach($analysis['weaknesses'] as $w)<li>{{ $w }}</li>@endforeach</ul>@else<p class="text-muted">لا توجد مواد ضعيفة</p>@endif</div>
        </div>
    </div>
</div>

<div class="card"><div class="card-header bg-info text-white"><h6 class="mb-0"><i class="fas fa-lightbulb"></i> التوصيات</h6></div>
    <div class="card-body"><ul class="mb-0">@foreach($analysis['recommendations'] as $r)<li class="mb-2">{{ $r }}</li>@endforeach</ul></div>
</div>
@endsection
