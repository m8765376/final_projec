@extends('layouts.app')
@section('title', 'إضافة فصل جديد')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-plus"></i> إضافة فصل جديد</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('classes.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">اسم الفصل <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="مثال: الصف الأول - أ">
                </div>
                <div class="col-md-3">
                    <label class="form-label">المرحلة <span class="text-danger">*</span></label>
                    <select name="grade_level" class="form-select" required>
                        @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">الصف {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الشعبة</label>
                    <input type="text" name="section" class="form-control" value="{{ old('section') }}" placeholder="أ، ب، ج...">
                </div>
                <div class="col-md-3">
                    <label class="form-label">السعة <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" class="form-control" value="{{ old('capacity', 30) }}" required min="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label">رقم القاعة</label>
                    <input type="text" name="room_number" class="form-control" value="{{ old('room_number') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">اختر</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">المعلم المشرف</label>
                    <select name="teacher_id" class="form-select">
                        <option value="">اختر</option>
                        @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">العام الدراسي <span class="text-danger">*</span></label>
                    <select name="academic_year_id" class="form-select" required>
                        @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ $year->is_current ? 'selected' : '' }}>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الفصل</button>
                <a href="{{ route('classes.index') }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
