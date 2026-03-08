@extends('layouts.app')
@section('title', 'الواجبات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-tasks"></i> الواجبات</h4>
    @if(auth()->user()->isTeacher() || auth()->user()->isSchoolAdmin() || auth()->user()->isBranchAdmin())
    <a href="{{ route('assignments.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إنشاء واجب</a>
    @endif
</div>

<div class="row g-4">
    @forelse($assignments as $assignment)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <h6 class="card-title mb-0">{{ $assignment->title }}</h6>
                    <span class="badge bg-{{ $assignment->status == 'published' ? 'success' : ($assignment->status == 'draft' ? 'warning' : 'secondary') }}">
                        {{ ['draft'=>'مسودة','published'=>'منشور','closed'=>'مغلق'][$assignment->status] ?? $assignment->status }}
                    </span>
                </div>
                <p class="text-muted small mb-2">{{ Str::limit($assignment->description, 100) }}</p>
                <div class="d-flex gap-3 text-muted small">
                    <span><i class="fas fa-school"></i> {{ $assignment->class_->name ?? '-' }}</span>
                    <span><i class="fas fa-book"></i> {{ $assignment->subject->name ?? '-' }}</span>
                    <span><i class="fas fa-star"></i> {{ $assignment->max_score }} درجة</span>
                </div>
                <div class="mt-2">
                    <span class="text-{{ $assignment->isOverdue() ? 'danger' : 'muted' }} small">
                        <i class="fas fa-clock"></i> {{ $assignment->due_date->format('Y/m/d H:i') }}
                        {{ $assignment->isOverdue() ? '(منتهي)' : '' }}
                    </span>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> عرض</a>
                @if(auth()->user()->isTeacher() || auth()->user()->isSchoolAdmin())
                <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                <form method="POST" action="{{ route('assignments.destroy', $assignment) }}" class="d-inline" onsubmit="return confirm('هل أنت متأكد؟')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">لا توجد واجبات</div></div></div>
    @endforelse
</div>
@if($assignments->hasPages())<div class="mt-4">{{ $assignments->links() }}</div>@endif
@endsection
