@extends('layouts.app')
@section('title', 'إضافة مدرس جديد')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-user-plus"></i> إضافة مدرس جديد</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('teachers.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">كلمة المرور <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="col-md-6">
                    <label class="form-label">الهاتف</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">الجنس <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select" required>
                        <option value="male">ذكر</option>
                        <option value="female">أنثى</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">المؤهل</label>
                    <input type="text" name="qualification" class="form-control" value="{{ old('qualification') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">التخصص</label>
                    <input type="text" name="specialization" class="form-control" value="{{ old('specialization') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">اختر الفرع</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">تاريخ التعيين</label>
                    <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">الراتب</label>
                    <input type="number" name="salary" class="form-control" step="0.01" value="{{ old('salary') }}">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ المدرس</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
