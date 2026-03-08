@extends('layouts.app')
@section('title', 'ملف الطالب')

@section('content')
<div class="row g-4">
    <!-- Student Info Card -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:white;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;">
                    {{ mb_substr($student->user->name, 0, 1) }}
                </div>
                <h5>{{ $student->user->name }}</h5>
                <p class="text-muted mb-1">{{ $student->student_id }}</p>
                <span class="badge bg-{{ $student->status == 'active' ? 'success' : 'secondary' }} mb-3">
                    {{ $student->status == 'active' ? 'نشط' : $student->status }}
                </span>

                <hr>
                <div class="text-start">
                    <p><i class="fas fa-envelope text-muted"></i> {{ $student->user->email }}</p>
                    <p><i class="fas fa-phone text-muted"></i> {{ $student->user->phone ?? '-' }}</p>
                    <p><i class="fas fa-school text-muted"></i> {{ $student->class_->name ?? '-' }}</p>
                    <p><i class="fas fa-building text-muted"></i> {{ $student->branch->name ?? '-' }}</p>
                    <p><i class="fas fa-calendar text-muted"></i> قبول: {{ $student->admission_date?->format('Y/m/d') ?? '-' }}</p>
                    <p><i class="fas fa-tint text-muted"></i> فصيلة الدم: {{ $student->blood_group ?? '-' }}</p>
                </div>

                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning"><i class="fas fa-edit"></i> تعديل</a>
                    <a href="{{ route('grades.student-report', $student) }}" class="btn btn-info"><i class="fas fa-chart-line"></i> تقرير الدرجات</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats & Details -->
    <div class="col-md-8">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value text-success">{{ $student->getAttendanceRate() }}%</div>
                    <div class="stat-label">نسبة الحضور</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value text-primary">{{ $student->getAverageScore() }}%</div>
                    <div class="stat-label">المعدل العام</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value text-warning">{{ $student->payments->where('status', 'pending')->count() }}</div>
                    <div class="stat-label">فواتير معلقة</div>
                </div>
            </div>
        </div>

        <!-- Recent Grades -->
        <div class="card mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-chart-line"></i> آخر الدرجات</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>المادة</th><th>النصفي</th><th>النهائي</th><th>الإجمالي</th><th>التقدير</th></tr></thead>
                    <tbody>
                        @forelse($student->grades->take(5) as $grade)
                        <tr>
                            <td>{{ $grade->subject->name ?? '-' }}</td>
                            <td>{{ $grade->midterm_score ?? '-' }}</td>
                            <td>{{ $grade->final_score ?? '-' }}</td>
                            <td><strong>{{ $grade->total_score }}</strong></td>
                            <td><span class="badge bg-{{ $grade->total_score >= 60 ? 'success' : 'danger' }}">{{ $grade->grade_letter }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">لا توجد درجات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-clipboard-check"></i> آخر سجلات الحضور</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>التاريخ</th><th>الحالة</th><th>وقت الحضور</th></tr></thead>
                    <tbody>
                        @forelse($student->attendances->sortByDesc('date')->take(10) as $att)
                        <tr>
                            <td>{{ $att->date->format('Y/m/d') }}</td>
                            <td>
                                @php $labels = ['present'=>'حاضر','absent'=>'غائب','late'=>'متأخر','excused'=>'مستأذن']; @endphp
                                <span class="badge badge-{{ $att->status }}">{{ $labels[$att->status] ?? $att->status }}</span>
                            </td>
                            <td>{{ $att->check_in_time ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">لا توجد سجلات حضور</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
