@extends('layouts.app')
@section('title', 'المواد الدراسية')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-book"></i> المواد الدراسية</h4>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة مادة</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>الكود</th><th>الاسم</th><th>الساعات</th><th>النوع</th><th>الحالة</th><th>إجراءات</th></tr></thead>
            <tbody>
                @forelse($subjects as $subject)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><code>{{ $subject->code ?? '-' }}</code></td>
                    <td><strong>{{ $subject->name }}</strong><br><small class="text-muted">{{ Str::limit($subject->description, 50) }}</small></td>
                    <td>{{ $subject->credit_hours }}</td>
                    <td>{{ $subject->type == 'required' ? 'إجبارية' : 'اختيارية' }}</td>
                    <td><span class="badge bg-{{ $subject->is_active ? 'success' : 'secondary' }}">{{ $subject->is_active ? 'نشطة' : 'معطلة' }}</span></td>
                    <td>
                        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('subjects.destroy', $subject) }}" class="d-inline" onsubmit="return confirm('هل أنت متأكد؟')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">لا توجد مواد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($subjects->hasPages())<div class="card-footer">{{ $subjects->links() }}</div>@endif
</div>
@endsection
