@extends('layouts.app')
@section('title', $exam->title)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">{{ $exam->title }}</h5></div>
            <div class="card-body">
                <p>{{ $exam->description }}</p>
                <div class="row g-3">
                    <div class="col-md-3"><strong>النوع:</strong> {{ $exam->type }}</div>
                    <div class="col-md-3"><strong>المدة:</strong> {{ $exam->duration_minutes }} دقيقة</div>
                    <div class="col-md-3"><strong>الدرجة:</strong> {{ $exam->total_marks }}</div>
                    <div class="col-md-3"><strong>النجاح:</strong> {{ $exam->passing_marks }}</div>
                    <div class="col-md-6"><strong>البدء:</strong> {{ $exam->start_time->format('Y/m/d H:i') }}</div>
                    <div class="col-md-6"><strong>الانتهاء:</strong> {{ $exam->end_time->format('Y/m/d H:i') }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h6 class="mb-0">الأسئلة ({{ $exam->questions->count() }})</h6></div>
            <div class="card-body">
                @forelse($exam->questions as $q)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between"><strong>س{{ $loop->iteration }}:</strong><span class="badge bg-primary">{{ $q->marks }} درجة</span></div>
                    <p class="mt-2">{{ $q->question }}</p>
                    @if($q->type == 'multiple_choice' && $q->options)
                    <ul class="list-unstyled">@foreach($q->options as $opt)<li class="mb-1"><i class="fas fa-circle text-muted" style="font-size:0.5rem"></i> {{ $opt }}</li>@endforeach</ul>
                    @endif
                    <small class="text-muted">النوع: {{ ['multiple_choice'=>'اختيار متعدد','true_false'=>'صح/خطأ','short_answer'=>'إجابة قصيرة','essay'=>'مقالي','fill_blank'=>'ملء الفراغ'][$q->type] ?? $q->type }}</small>
                </div>
                @empty
                <p class="text-center text-muted">لا توجد أسئلة</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">النتائج ({{ $exam->attempts->count() }})</h6></div>
            <div class="card-body p-0">
                @forelse($exam->attempts->sortByDesc('total_score') as $att)
                <div class="border-bottom p-3 d-flex justify-content-between">
                    <span>{{ $att->student->user->name ?? '-' }}</span>
                    <strong class="text-{{ ($att->percentage ?? 0) >= 50 ? 'success' : 'danger' }}">{{ $att->total_score }}/{{ $exam->total_marks }}</strong>
                </div>
                @empty
                <div class="p-3 text-center text-muted">لا توجد محاولات</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
