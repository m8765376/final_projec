@extends('layouts.app')
@section('title', 'إنشاء امتحان')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-plus"></i> إنشاء امتحان جديد</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('exams.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label">العنوان</label><input type="text" name="title" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">النوع</label><select name="type" class="form-select"><option value="quiz">اختبار قصير</option><option value="midterm">نصفي</option><option value="final">نهائي</option><option value="practice">تدريبي</option></select></div>
                <div class="col-md-12"><label class="form-label">الوصف</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                <div class="col-md-4"><label class="form-label">الفصل</label><select name="class_id" class="form-select" required><option value="">اختر</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">المادة</label><select name="subject_id" class="form-select" required><option value="">اختر</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">المدة (دقيقة)</label><input type="number" name="duration_minutes" class="form-control" value="60" required></div>
                <div class="col-md-3"><label class="form-label">الدرجة الكلية</label><input type="number" name="total_marks" class="form-control" value="100" required></div>
                <div class="col-md-3"><label class="form-label">درجة النجاح</label><input type="number" name="passing_marks" class="form-control" value="50" required></div>
                <div class="col-md-3"><label class="form-label">وقت البدء</label><input type="datetime-local" name="start_time" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">وقت الانتهاء</label><input type="datetime-local" name="end_time" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">أقصى محاولات</label><input type="number" name="max_attempts" class="form-control" value="1"></div>
                <div class="col-md-3"><div class="form-check mt-4"><input type="checkbox" name="shuffle_questions" class="form-check-input" id="shuffle"><label class="form-check-label" for="shuffle">خلط الأسئلة</label></div></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> إنشاء ومتابعة إضافة الأسئلة</button></div>
        </form>
    </div>
</div>
@endsection
