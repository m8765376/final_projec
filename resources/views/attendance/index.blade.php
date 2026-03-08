@extends('layouts.app')
@section('title', 'الحضور والغياب')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-clipboard-check"></i> الحضور والغياب</h4>
    <div>
        <a href="{{ route('attendance.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> تسجيل حضور</a>
        <a href="{{ route('attendance.report') }}" class="btn btn-info"><i class="fas fa-chart-bar"></i> التقارير</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ request('date', date('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <select name="class_id" class="form-select">
                    <option value="">كل الفصول</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>حاضر</option>
                    <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>غائب</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>متأخر</option>
                    <option value="excused" {{ request('status') == 'excused' ? 'selected' : '' }}>مستأذن</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>الطالب</th><th>الفصل</th><th>التاريخ</th><th>الحالة</th><th>الوقت</th><th>الطريقة</th></tr></thead>
            <tbody>
                @forelse($attendances as $att)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $att->student->user->name ?? '-' }}</td>
                    <td>{{ $att->class_->name ?? '-' }}</td>
                    <td>{{ $att->date->format('Y/m/d') }}</td>
                    <td>
                        @php $statusLabels = ['present'=>'حاضر','absent'=>'غائب','late'=>'متأخر','excused'=>'مستأذن']; @endphp
                        <span class="badge badge-{{ $att->status }}">{{ $statusLabels[$att->status] ?? $att->status }}</span>
                    </td>
                    <td>{{ $att->check_in_time ?? '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $att->method == 'qr_code' ? 'QR' : 'يدوي' }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">لا توجد سجلات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($attendances->hasPages())
    <div class="card-footer">{{ $attendances->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
