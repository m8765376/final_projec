@extends('layouts.app')
@section('title', 'إدخال الدرجات')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-edit"></i> إدخال الدرجات</h5></div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label">الفصل</label><select name="class_id" class="form-select" onchange="this.form.submit()"><option value="">اختر</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">المادة</label><select name="subject_id" class="form-select"><option value="">اختر</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">الفترة</label><select name="term" class="form-select"><option value="first">الأولى</option><option value="second">الثانية</option><option value="final">النهائية</option></select></div>
        </form>

        @if($students->count() > 0 && request('subject_id'))
        <form method="POST" action="{{ route('grades.store') }}">
            @csrf
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">
            <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
            <input type="hidden" name="term" value="{{ request('term', 'first') }}">

            <table class="table">
                <thead><tr><th>الطالب</th><th>النصفي (40)</th><th>النهائي (40)</th><th>الواجبات (10)</th><th>المشاركة (10)</th></tr></thead>
                <tbody>
                    @foreach($students as $i => $student)
                    <tr>
                        <td><input type="hidden" name="grades[{{ $i }}][student_id]" value="{{ $student->id }}">{{ $student->user->name }}</td>
                        <td><input type="number" name="grades[{{ $i }}][midterm_score]" class="form-control form-control-sm" min="0" max="40" step="0.5"></td>
                        <td><input type="number" name="grades[{{ $i }}][final_score]" class="form-control form-control-sm" min="0" max="40" step="0.5"></td>
                        <td><input type="number" name="grades[{{ $i }}][homework_score]" class="form-control form-control-sm" min="0" max="10" step="0.5"></td>
                        <td><input type="number" name="grades[{{ $i }}][participation_score]" class="form-control form-control-sm" min="0" max="10" step="0.5"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الدرجات</button>
        </form>
        @endif
    </div>
</div>
@endsection
