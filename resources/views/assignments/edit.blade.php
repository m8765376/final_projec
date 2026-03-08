@extends('layouts.app')
@section('title', 'تعديل الواجب')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-edit"></i> تعديل: {{ $assignment->title }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('assignments.update', $assignment) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-12"><label class="form-label">العنوان</label><input type="text" name="title" class="form-control" value="{{ old('title', $assignment->title) }}" required></div>
                <div class="col-md-12"><label class="form-label">الوصف</label><textarea name="description" class="form-control" rows="4">{{ old('description', $assignment->description) }}</textarea></div>
                <div class="col-md-4"><label class="form-label">الفصل</label><select name="class_id" class="form-select" required>@foreach($classes as $c)<option value="{{ $c->id }}" {{ $assignment->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">المادة</label><select name="subject_id" class="form-select" required>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ $assignment->subject_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">الدرجة</label><input type="number" name="max_score" class="form-control" value="{{ old('max_score', $assignment->max_score) }}" required></div>
                <div class="col-md-4"><label class="form-label">تاريخ التسليم</label><input type="datetime-local" name="due_date" class="form-control" value="{{ old('due_date', $assignment->due_date->format('Y-m-d\TH:i')) }}" required></div>
                <div class="col-md-4"><label class="form-label">الحالة</label><select name="status" class="form-select">@foreach(['draft'=>'مسودة','published'=>'منشور','closed'=>'مغلق'] as $v=>$l)<option value="{{ $v }}" {{ $assignment->status == $v ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button><a href="{{ route('assignments.show', $assignment) }}" class="btn btn-secondary ms-2">إلغاء</a></div>
        </form>
    </div>
</div>
@endsection
