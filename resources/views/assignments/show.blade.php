@extends('layouts.app')
@section('title', $assignment->title)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">{{ $assignment->title }}</h5>
                <span class="badge bg-{{ $assignment->status == 'published' ? 'success' : 'warning' }}">{{ $assignment->status }}</span>
            </div>
            <div class="card-body">
                <div class="mb-3">{!! nl2br(e($assignment->description)) !!}</div>
                <div class="d-flex gap-3 text-muted">
                    <span><i class="fas fa-school"></i> {{ $assignment->class_->name ?? '-' }}</span>
                    <span><i class="fas fa-book"></i> {{ $assignment->subject->name ?? '-' }}</span>
                    <span><i class="fas fa-user"></i> {{ $assignment->teacher->name ?? '-' }}</span>
                    <span><i class="fas fa-star"></i> {{ $assignment->max_score }} درجة</span>
                    <span><i class="fas fa-clock"></i> {{ $assignment->due_date->format('Y/m/d H:i') }}</span>
                </div>
                @if($assignment->file_path)
                <div class="mt-3"><a href="{{ Storage::url($assignment->file_path) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> تحميل الملف</a></div>
                @endif
            </div>
        </div>

        <!-- Student submission form -->
        @if(auth()->user()->isStudent())
        <div class="card mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-upload"></i> تسليم الواجب</h6></div>
            <div class="card-body">
                @if($userSubmission)
                <div class="alert alert-info">
                    <strong>تم التسليم</strong> بتاريخ {{ $userSubmission->submitted_at->format('Y/m/d H:i') }}
                    @if($userSubmission->score !== null) - الدرجة: <strong>{{ $userSubmission->score }}/{{ $assignment->max_score }}</strong>@endif
                </div>
                @if($userSubmission->feedback)<p><strong>ملاحظات المعلم:</strong> {{ $userSubmission->feedback }}</p>@endif
                @else
                <form method="POST" action="{{ route('assignments.submit', $assignment) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3"><label class="form-label">الإجابة</label><textarea name="content" class="form-control" rows="4"></textarea></div>
                    <div class="mb-3"><label class="form-label">ملف مرفق</label><input type="file" name="file" class="form-control"></div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> تسليم</button>
                </form>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Submissions list (for teachers) -->
    <div class="col-md-4">
        @if(auth()->user()->isTeacher() || auth()->user()->isSchoolAdmin())
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-list"></i> التسليمات ({{ $assignment->submissions->count() }})</h6></div>
            <div class="card-body p-0">
                @forelse($assignment->submissions as $sub)
                <div class="border-bottom p-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $sub->student->user->name ?? '-' }}</strong>
                        <span class="badge bg-{{ $sub->status == 'graded' ? 'success' : ($sub->status == 'late' ? 'warning' : 'info') }}">{{ $sub->status }}</span>
                    </div>
                    <small class="text-muted">{{ $sub->submitted_at->format('Y/m/d H:i') }}</small>
                    @if($sub->status != 'graded')
                    <form method="POST" action="{{ route('submissions.grade', $sub) }}" class="mt-2">
                        @csrf
                        <div class="input-group input-group-sm">
                            <input type="number" name="score" class="form-control" placeholder="الدرجة" min="0" max="{{ $assignment->max_score }}" required>
                            <input type="text" name="feedback" class="form-control" placeholder="ملاحظات">
                            <button class="btn btn-success"><i class="fas fa-check"></i></button>
                        </div>
                    </form>
                    @else
                    <div class="mt-1"><strong>{{ $sub->score }}/{{ $assignment->max_score }}</strong></div>
                    @endif
                </div>
                @empty
                <div class="p-3 text-center text-muted">لا توجد تسليمات</div>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
