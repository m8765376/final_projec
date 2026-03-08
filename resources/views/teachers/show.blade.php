@extends('layouts.app')
@section('title', 'ملف المدرس')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#10b981,#059669);color:white;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;">
                    {{ mb_substr($teacher->user->name, 0, 1) }}
                </div>
                <h5>{{ $teacher->user->name }}</h5>
                <p class="text-muted">{{ $teacher->employee_id }}</p>
                <span class="badge bg-{{ $teacher->status == 'active' ? 'success' : 'warning' }}">{{ $teacher->status == 'active' ? 'نشط' : $teacher->status }}</span>
                <hr>
                <div class="text-start">
                    <p><i class="fas fa-envelope text-muted"></i> {{ $teacher->user->email }}</p>
                    <p><i class="fas fa-phone text-muted"></i> {{ $teacher->user->phone ?? '-' }}</p>
                    <p><i class="fas fa-graduation-cap text-muted"></i> {{ $teacher->qualification ?? '-' }}</p>
                    <p><i class="fas fa-book text-muted"></i> {{ $teacher->specialization ?? '-' }}</p>
                    <p><i class="fas fa-building text-muted"></i> {{ $teacher->branch->name ?? '-' }}</p>
                    <p><i class="fas fa-calendar text-muted"></i> تعيين: {{ $teacher->joining_date?->format('Y/m/d') ?? '-' }}</p>
                </div>
                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning w-100 mt-2"><i class="fas fa-edit"></i> تعديل</a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-school"></i> الفصول المسندة</h6></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>الفصل</th><th>المرحلة</th><th>عدد الطلاب</th></tr></thead>
                    <tbody>
                        @forelse($teacher->homeClasses as $class)
                        <tr>
                            <td><a href="{{ route('classes.show', $class) }}">{{ $class->name }}</a></td>
                            <td>{{ $class->grade_level }}</td>
                            <td>{{ $class->students->count() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">لا توجد فصول مسندة</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
