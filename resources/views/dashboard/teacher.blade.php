@extends('layouts.app')
@section('title', 'لوحة التحكم - المدرس')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">فصولي</div>
                    <div class="stat-value text-primary">{{ $myClasses->count() }}</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-school"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">طلابي</div>
                    <div class="stat-value text-success">{{ $totalStudents }}</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">واجبات نشطة</div>
                    <div class="stat-value text-warning">{{ $pendingAssignments }}</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-tasks"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0"><i class="fas fa-school"></i> فصولي</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($myClasses as $class)
                    <a href="{{ route('classes.show', $class) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>{{ $class->name }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $class->students->count() }} طالب</span>
                    </a>
                    @empty
                    <div class="list-group-item text-center text-muted">لا توجد فصول مسندة</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-calendar"></i> الامتحانات القادمة</h5></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($upcomingExams as $exam)
                    <a href="{{ route('exams.show', $exam) }}" class="list-group-item list-group-item-action">
                        <strong>{{ $exam->title }}</strong>
                        <br><small class="text-muted">{{ $exam->start_time->format('Y/m/d H:i') }}</small>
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
