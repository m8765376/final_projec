@extends('layouts.app')
@section('title', 'لوحة التحكم - المدير العام')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">المدارس</div>
                    <div class="stat-value">{{ $totalSchools }}</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-school"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">الطلاب</div>
                    <div class="stat-value">{{ $totalStudents }}</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">المدرسون</div>
                    <div class="stat-value">{{ $totalTeachers }}</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">الإيرادات</div>
                    <div class="stat-value">{{ number_format($totalRevenue) }} <small class="fs-6">ر.س</small></div>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> الإيرادات الشهرية</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-school"></i> آخر المدارس</h5></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentSchools as $school)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $school->name }}</strong>
                            <br><small class="text-muted">{{ $school->city }}</small>
                        </div>
                        <span class="badge bg-{{ $school->is_active ? 'success' : 'secondary' }}">
                            {{ $school->is_active ? 'نشط' : 'معطل' }}
                        </span>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted">لا توجد مدارس</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const months = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const revenueData = @json($monthlyRevenue);
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'الإيرادات (ر.س)',
            data: months.map((_, i) => revenueData[i+1] || 0),
            backgroundColor: 'rgba(79, 70, 229, 0.2)',
            borderColor: '#4f46e5',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
});
</script>
@endpush
