@extends('layouts.app')
@section('title', 'لوحة التحكم - مدير الفرع')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">الطلاب</div>
                    <div class="stat-value text-primary">{{ $totalStudents }}</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">المدرسون</div>
                    <div class="stat-value text-success">{{ $totalTeachers }}</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">الفصول</div>
                    <div class="stat-value text-warning">{{ $totalClasses }}</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-school"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-clipboard-check"></i> حضور اليوم</h5></div>
            <div class="card-body">
                <canvas id="attendanceChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-bullhorn"></i> آخر الإعلانات</h5></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentAnnouncements as $ann)
                    <div class="list-group-item">
                        <strong>{{ $ann->title }}</strong>
                        <br><small class="text-muted">{{ $ann->created_at->diffForHumans() }}</small>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted">لا توجد إعلانات</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const att = @json($todayAttendance);
new Chart(document.getElementById('attendanceChart'), {
    type: 'doughnut',
    data: {
        labels: ['حاضر', 'غائب', 'متأخر', 'مستأذن'],
        datasets: [{ data: [att.present, att.absent, att.late, att.excused], backgroundColor: ['#10b981','#ef4444','#f59e0b','#3b82f6'] }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush
