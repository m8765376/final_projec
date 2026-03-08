@extends('layouts.app')
@section('title', 'إنشاء واجب')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-plus"></i> إنشاء واجب جديد</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('assignments.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-12"><label class="form-label">العنوان</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div>
                <div class="col-md-12"><label class="form-label">الوصف</label><textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea></div>
                <div class="col-md-4"><label class="form-label">الفصل</label><select name="class_id" class="form-select" required><option value="">اختر</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">المادة</label><select name="subject_id" class="form-select" required><option value="">اختر</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">الدرجة القصوى</label><input type="number" name="max_score" class="form-control" value="{{ old('max_score', 100) }}" required></div>
                <div class="col-md-4"><label class="form-label">تاريخ التسليم</label><input type="datetime-local" name="due_date" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">الحالة</label><select name="status" class="form-select"><option value="draft">مسودة</option><option value="published">نشر مباشرة</option></select></div>
                <div class="col-md-4"><label class="form-label">ملف مرفق</label><input type="file" name="file" class="form-control"></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> إنشاء الواجب</button><a href="{{ route('assignments.index') }}" class="btn btn-secondary ms-2">إلغاء</a></div>
        </form>
    </div>
</div>
@endsection
