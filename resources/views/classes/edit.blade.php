@extends('layouts.app')
@section('title', 'تعديل الفصل')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-edit"></i> تعديل: {{ $class->name }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('classes.update', $class) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">اسم الفصل</label><input type="text" name="name" class="form-control" value="{{ old('name', $class->name) }}" required></div>
                <div class="col-md-3"><label class="form-label">المرحلة</label><select name="grade_level" class="form-select" required>@for($i=1;$i<=12;$i++)<option value="{{ $i }}" {{ $class->grade_level == $i ? 'selected' : '' }}>الصف {{ $i }}</option>@endfor</select></div>
                <div class="col-md-3"><label class="form-label">الشعبة</label><input type="text" name="section" class="form-control" value="{{ old('section', $class->section) }}"></div>
                <div class="col-md-3"><label class="form-label">السعة</label><input type="number" name="capacity" class="form-control" value="{{ old('capacity', $class->capacity) }}" required></div>
                <div class="col-md-3"><label class="form-label">رقم القاعة</label><input type="text" name="room_number" class="form-control" value="{{ old('room_number', $class->room_number) }}"></div>
                <div class="col-md-3"><label class="form-label">الفرع</label><select name="branch_id" class="form-select"><option value="">اختر</option>@foreach($branches as $b)<option value="{{ $b->id }}" {{ $class->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">المعلم</label><select name="teacher_id" class="form-select"><option value="">اختر</option>@foreach($teachers as $t)<option value="{{ $t->id }}" {{ $class->teacher_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">الحالة</label><select name="is_active" class="form-select"><option value="1" {{ $class->is_active ? 'selected' : '' }}>نشط</option><option value="0" {{ !$class->is_active ? 'selected' : '' }}>معطل</option></select></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <a href="{{ route('classes.show', $class) }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
