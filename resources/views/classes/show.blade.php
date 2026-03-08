@extends('layouts.app')
@section('title', $class->name)

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-primary">{{ $class->students->count() }}</div><div class="stat-label">طلاب</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-success">{{ $class->subjects->count() }}</div><div class="stat-label">مواد</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-warning">{{ $class->capacity }}</div><div class="stat-label">السعة</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="stat-value text-info">{{ $class->homeTeacher->name ?? '-' }}</div><div class="stat-label">المعلم المشرف</div></div></div>
</div>

<div class="card">
    <div class="card-header"><h6 class="mb-0"><i class="fas fa-users"></i> قائمة الطلاب</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>رقم الطالب</th><th>الاسم</th><th>البريد</th><th>الإجراءات</th></tr></thead>
            <tbody>
                @forelse($class->students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><code>{{ $student->student_id }}</code></td>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td><a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">لا يوجد طلاب في هذا الفصل</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
