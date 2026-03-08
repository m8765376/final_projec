@extends('layouts.app')
@section('title', 'إدارة الفصول')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-school"></i> الفصول الدراسية</h4>
    <a href="{{ route('classes.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة فصل</a>
</div>

<div class="row g-4">
    @forelse($classes as $class)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title mb-0">{{ $class->name }}</h5>
                    <span class="badge bg-{{ $class->is_active ? 'success' : 'secondary' }}">{{ $class->is_active ? 'نشط' : 'معطل' }}</span>
                </div>
                <p class="text-muted mb-2"><i class="fas fa-layer-group"></i> المرحلة: {{ $class->grade_level }} {{ $class->section ? '- شعبة ' . $class->section : '' }}</p>
                <p class="text-muted mb-2"><i class="fas fa-user-tie"></i> المعلم: {{ $class->homeTeacher->name ?? 'غير محدد' }}</p>
                <p class="text-muted mb-2"><i class="fas fa-users"></i> السعة: {{ $class->students_count ?? 0 }}/{{ $class->capacity }}</p>
                <p class="text-muted mb-0"><i class="fas fa-building"></i> {{ $class->branch->name ?? '-' }}</p>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('classes.show', $class) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> عرض</a>
                <a href="{{ route('classes.edit', $class) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> تعديل</a>
                <form method="POST" action="{{ route('classes.destroy', $class) }}" class="d-inline" onsubmit="return confirm('هل أنت متأكد؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">لا توجد فصول</div></div></div>
    @endforelse
</div>

@if($classes->hasPages())
<div class="mt-4">{{ $classes->links() }}</div>
@endif
@endsection
