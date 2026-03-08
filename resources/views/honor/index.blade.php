@extends('layouts.app')
@section('title', 'تكريم الأوائل')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-trophy"></i> تكريم الأوائل</h4>
</div>

<!-- Calculate Form -->
<div class="card mb-4">
    <div class="card-header"><h6 class="mb-0">حساب أوائل الطلاب</h6></div>
    <div class="card-body">
        <form method="POST" action="{{ route('honor.calculate') }}" class="row g-3">
            @csrf
            <div class="col-md-4"><select name="class_id" class="form-select" required><option value="">اختر الفصل</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><select name="term" class="form-select" required><option value="first">الفترة الأولى</option><option value="second">الفترة الثانية</option><option value="final">النهائية</option></select></div>
            <div class="col-md-4"><button type="submit" class="btn btn-primary w-100"><i class="fas fa-calculator"></i> حساب الأوائل</button></div>
        </form>
    </div>
</div>

<!-- Honor Students List -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>المركز</th><th>الطالب</th><th>الفصل</th><th>الفترة</th><th>المعدل</th><th>GPA</th><th>شهادة</th></tr></thead>
            <tbody>
                @forelse($honorStudents as $honor)
                <tr class="{{ $honor->rank <= 3 ? 'table-warning' : '' }}">
                    <td>
                        @if($honor->rank == 1) <span class="text-warning fs-4"><i class="fas fa-trophy"></i></span>
                        @elseif($honor->rank == 2) <span class="text-secondary fs-4"><i class="fas fa-medal"></i></span>
                        @elseif($honor->rank == 3) <span class="text-danger fs-5"><i class="fas fa-medal"></i></span>
                        @else <span class="fw-bold">{{ $honor->rank }}</span>
                        @endif
                    </td>
                    <td><strong>{{ $honor->student->user->name ?? '-' }}</strong></td>
                    <td>{{ $honor->class_->name ?? '-' }}</td>
                    <td>{{ ['first'=>'الأولى','second'=>'الثانية','final'=>'النهائية'][$honor->term] ?? $honor->term }}</td>
                    <td><span class="badge bg-success fs-6">{{ $honor->average_score }}%</span></td>
                    <td>{{ $honor->gpa }}</td>
                    <td><a href="{{ route('honor.certificate', $honor) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-certificate"></i> شهادة</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">لا توجد نتائج - اختر الفصل والفترة ثم اضغط حساب</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($honorStudents->hasPages())<div class="card-footer">{{ $honorStudents->links() }}</div>@endif
</div>
@endsection
