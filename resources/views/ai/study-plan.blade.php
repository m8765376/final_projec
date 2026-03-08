@extends('layouts.app')
@section('title', 'خطة دراسية')

@section('content')
<h4 class="mb-4"><i class="fas fa-book-reader"></i> خطة دراسية: {{ $student->user->name }}</h4>

@forelse($plan as $item)
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <h6 class="mb-0">{{ $item['subject'] }}</h6>
        <span class="badge bg-{{ $item['priority'] == 'high' ? 'danger' : ($item['priority'] == 'medium' ? 'warning' : 'success') }}">
            {{ ['high'=>'أولوية عالية','medium'=>'أولوية متوسطة','low'=>'أولوية منخفضة'][$item['priority']] }}
        </span>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><strong>المعدل الحالي:</strong> {{ $item['current_average'] }}%</div>
            <div class="col-md-3"><strong>المعدل المستهدف:</strong> {{ $item['target_average'] }}%</div>
            <div class="col-md-3"><strong>ساعات المذاكرة:</strong> {{ $item['hours_per_week'] }} ساعات/أسبوع</div>
        </div>
        <div><strong>النصائح:</strong><ul class="mt-2">@foreach($item['tips'] as $tip)<li>{{ $tip }}</li>@endforeach</ul></div>
    </div>
</div>
@empty
<div class="card"><div class="card-body text-center text-muted py-5">لا توجد درجات كافية لإنشاء خطة دراسية</div></div>
@endforelse
@endsection
