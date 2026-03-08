@extends('layouts.app')
@section('title', 'الامتحانات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-file-alt"></i> الامتحانات</h4>
    @if(auth()->user()->isTeacher() || auth()->user()->isSchoolAdmin())
    <a href="{{ route('exams.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إنشاء امتحان</a>
    @endif
</div>

<div class="row g-4">
    @forelse($exams as $exam)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <h6>{{ $exam->title }}</h6>
                    <span class="badge bg-{{ $exam->is_published ? 'success' : 'warning' }}">{{ $exam->is_published ? 'منشور' : 'مسودة' }}</span>
                </div>
                <div class="d-flex gap-3 text-muted small mb-2">
                    <span><i class="fas fa-school"></i> {{ $exam->class_->name ?? '-' }}</span>
                    <span><i class="fas fa-book"></i> {{ $exam->subject->name ?? '-' }}</span>
                    <span><i class="fas fa-clock"></i> {{ $exam->duration_minutes }} دقيقة</span>
                </div>
                <div class="d-flex gap-3 text-muted small">
                    <span><i class="fas fa-star"></i> {{ $exam->total_marks }} درجة</span>
                    <span><i class="fas fa-tag"></i> {{ ['quiz'=>'اختبار قصير','midterm'=>'نصفي','final'=>'نهائي','practice'=>'تدريبي'][$exam->type] ?? $exam->type }}</span>
                </div>
                <div class="mt-2 small text-muted">
                    <i class="fas fa-calendar"></i> {{ $exam->start_time->format('Y/m/d H:i') }} - {{ $exam->end_time->format('H:i') }}
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('exams.show', $exam) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> عرض</a>
                @if(auth()->user()->isStudent() && $exam->isActive())
                <a href="{{ route('exams.take', $exam) }}" class="btn btn-sm btn-success"><i class="fas fa-play"></i> بدء</a>
                @endif
                @if(auth()->user()->isTeacher() || auth()->user()->isSchoolAdmin())
                <a href="{{ route('exams.questions', $exam) }}" class="btn btn-sm btn-primary"><i class="fas fa-question"></i> الأسئلة</a>
                @if(!$exam->is_published)
                <form method="POST" action="{{ route('exams.publish', $exam) }}" class="d-inline">@csrf<button class="btn btn-sm btn-success"><i class="fas fa-paper-plane"></i> نشر</button></form>
                @endif
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">لا توجد امتحانات</div></div></div>
    @endforelse
</div>
@if($exams->hasPages())<div class="mt-4">{{ $exams->links() }}</div>@endif
@endsection
