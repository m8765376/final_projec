@extends('layouts.app')
@section('title', 'إدارة الطلاب')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-user-graduate"></i> الطلاب</h4>
    <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة طالب</a>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو رقم الطالب..." value="{{ request('search') }}">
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
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>متخرج</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>موقوف</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> بحث</button>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>رقم الطالب</th>
                        <th>الاسم</th>
                        <th>البريد</th>
                        <th>الفصل</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                        <td><code>{{ $student->student_id }}</code></td>
                        <td>
                            <strong>{{ $student->user->name }}</strong>
                        </td>
                        <td>{{ $student->user->email }}</td>
                        <td>{{ $student->class_->name ?? '-' }}</td>
                        <td>
                            @php
                                $statusColors = ['active' => 'success', 'graduated' => 'info', 'transferred' => 'warning', 'suspended' => 'danger', 'withdrawn' => 'secondary'];
                                $statusLabels = ['active' => 'نشط', 'graduated' => 'متخرج', 'transferred' => 'منقول', 'suspended' => 'موقوف', 'withdrawn' => 'منسحب'];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$student->status] ?? 'secondary' }}">{{ $statusLabels[$student->status] ?? $student->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info" title="عرض"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning" title="تعديل"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline" onsubmit="return confirm('هل أنت متأكد؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="حذف"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">لا يوجد طلاب</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
    <div class="card-footer">{{ $students->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
