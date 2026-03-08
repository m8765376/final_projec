@extends('layouts.app')
@section('title', 'تعديل المادة')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-edit"></i> تعديل: {{ $subject->name }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('subjects.update', $subject) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">الاسم</label><input type="text" name="name" class="form-control" value="{{ $subject->name }}" required></div>
                <div class="col-md-6"><label class="form-label">الكود</label><input type="text" name="code" class="form-control" value="{{ $subject->code }}"></div>
                <div class="col-md-12"><label class="form-label">الوصف</label><textarea name="description" class="form-control" rows="3">{{ $subject->description }}</textarea></div>
                <div class="col-md-4"><label class="form-label">الساعات</label><input type="number" name="credit_hours" class="form-control" value="{{ $subject->credit_hours }}"></div>
                <div class="col-md-4"><label class="form-label">النوع</label><select name="type" class="form-select"><option value="required" {{ $subject->type == 'required' ? 'selected' : '' }}>إجبارية</option><option value="elective" {{ $subject->type == 'elective' ? 'selected' : '' }}>اختيارية</option></select></div>
                <div class="col-md-4"><label class="form-label">الحالة</label><select name="is_active" class="form-select"><option value="1" {{ $subject->is_active ? 'selected' : '' }}>نشطة</option><option value="0" {{ !$subject->is_active ? 'selected' : '' }}>معطلة</option></select></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button></div>
        </form>
    </div>
</div>
@endsection
