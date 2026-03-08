@extends('layouts.app')
@section('title', 'لوحة التحكم - ولي الأمر')

@section('content')
<div class="row g-4 mb-4">
    @forelse($children as $child)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user-graduate"></i> {{ $child->user->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-4 text-center">
                        <div class="fw-bold text-primary fs-4">{{ $child->getAttendanceRate() }}%</div>
                        <small class="text-muted">الحضور</small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="fw-bold text-success fs-4">{{ $child->getAverageScore() }}%</div>
                        <small class="text-muted">المعدل</small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="fw-bold text-info fs-4">{{ $child->class_->name ?? '-' }}</div>
                        <small class="text-muted">الفصل</small>
                    </div>
                </div>
                <a href="{{ route('grades.student-report', $child) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-chart-line"></i> تقرير الدرجات
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="fas fa-users fa-3x mb-3"></i>
                <p>لم يتم ربط أي طلاب بحسابك بعد</p>
            </div>
        </div>
    </div>
    @endforelse
</div>

<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-bullhorn"></i> الإعلانات</h5></div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($announcements as $ann)
            <div class="list-group-item">
                <strong>{{ $ann->title }}</strong>
                <p class="mb-0 text-muted small">{{ Str::limit($ann->content, 100) }}</p>
            </div>
            @empty
            <div class="list-group-item text-center text-muted">لا توجد إعلانات</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
