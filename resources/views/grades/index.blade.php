@extends('layouts.app')
@section('title', 'الدرجات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-chart-line"></i> الدرجات</h4>
    @if(!auth()->user()->isStudent() && !auth()->user()->isParent())
    <a href="{{ route('grades.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إدخال درجات</a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3"><select name="class_id" class="form-select"><option value="">كل الفصول</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><select name="subject_id" class="form-select"><option value="">كل المواد</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><select name="term" class="form-select"><option value="">كل الفترات</option><option value="first" {{ request('term') == 'first' ? 'selected' : '' }}>الأولى</option><option value="second" {{ request('term') == 'second' ? 'selected' : '' }}>الثانية</option><option value="final" {{ request('term') == 'final' ? 'selected' : '' }}>النهائية</option></select></div>
            <div class="col-md-3"><button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> عرض</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>الطالب</th><th>المادة</th><th>الفصل</th><th>الفترة</th><th>النصفي</th><th>النهائي</th><th>الإجمالي</th><th>التقدير</th></tr></thead>
            <tbody>
                @forelse($grades as $grade)
                <tr>
                    <td>{{ $grade->student->user->name ?? '-' }}</td>
                    <td>{{ $grade->subject->name ?? '-' }}</td>
                    <td>{{ $grade->class_->name ?? '-' }}</td>
                    <td>{{ ['first'=>'الأولى','second'=>'الثانية','final'=>'النهائية'][$grade->term] ?? $grade->term }}</td>
                    <td>{{ $grade->midterm_score ?? '-' }}</td>
                    <td>{{ $grade->final_score ?? '-' }}</td>
                    <td><strong>{{ $grade->total_score }}</strong></td>
                    <td><span class="badge bg-{{ $grade->total_score >= 60 ? 'success' : 'danger' }}">{{ $grade->grade_letter }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">لا توجد درجات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($grades->hasPages())<div class="card-footer">{{ $grades->withQueryString()->links() }}</div>@endif
</div>
@endsection
