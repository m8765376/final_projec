@extends('layouts.app')
@section('title', 'إدارة المدرسين')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-chalkboard-teacher"></i> المدرسون</h4>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة مدرس</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو رقم الموظف..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">كل الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="on_leave" {{ request('status') == 'on_leave' ? 'selected' : '' }}>إجازة</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> بحث</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>رقم الموظف</th><th>الاسم</th><th>التخصص</th><th>الفرع</th><th>الحالة</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><code>{{ $teacher->employee_id }}</code></td>
                    <td><strong>{{ $teacher->user->name }}</strong></td>
                    <td>{{ $teacher->specialization ?? '-' }}</td>
                    <td>{{ $teacher->branch->name ?? '-' }}</td>
                    <td><span class="badge bg-{{ $teacher->status == 'active' ? 'success' : 'warning' }}">{{ $teacher->status == 'active' ? 'نشط' : $teacher->status }}</span></td>
                    <td>
                        <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" class="d-inline" onsubmit="return confirm('هل أنت متأكد؟')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">لا يوجد مدرسون</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($teachers->hasPages())
    <div class="card-footer">{{ $teachers->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
