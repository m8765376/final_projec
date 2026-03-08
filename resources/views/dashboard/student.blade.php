@extends('layouts.app')
@section('title', 'لوحة التحكم - الطالب')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">نسبة الحضور</div>
                    <div class="stat-value text-success">{{ $attendanceRate }}%</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-clipboard-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">المعدل العام</div>
                    <div class="stat-value text-primary">{{ $averageScore }}%</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">واجبات معلقة</div>
                    <div class="stat-value text-warning">{{ $pendingAssignments }}</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-tasks"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">امتحانات قادمة</div>
                    <div class="stat-value text-danger">{{ $upcomingExams->count() }}</div>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fas fa-file-alt"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-line"></i> آخر الدرجات</h5></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>المادة</th><th>الدرجة</th><th>التقدير</th></tr></thead>
                    <tbody>
                        @forelse($recentGrades as $grade)
                        <tr>
                            <td>{{ $grade->subject->name ?? '-' }}</td>
                            <td>{{ $grade->total_score }}</td>
                            <td><span class="badge bg-{{ $grade->total_score >= 60 ? 'success' : 'danger' }}">{{ $grade->grade_letter }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">لا توجد درجات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-calendar"></i> الامتحانات القادمة</h5></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($upcomingExams as $exam)
                    <a href="{{ route('exams.take', $exam) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $exam->title }}</strong>
                            <span class="badge bg-info">{{ $exam->type }}</span>
                        </div>
                        <small class="text-muted">{{ $exam->start_time->format('Y/m/d H:i') }} - {{ $exam->duration_minutes }} دقيقة</small>
                    </a>
                    @empty
                    <div class="list-group-item text-center text-muted">لا توجد امتحانات قادمة</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
