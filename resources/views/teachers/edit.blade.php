@extends('layouts.app')
@section('title', 'تعديل بيانات المدرس')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-user-edit"></i> تعديل: {{ $teacher->user->name }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('teachers.update', $teacher) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->user->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">البريد</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->user->email) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">الهاتف</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->user->phone) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">الجنس</label>
                    <select name="gender" class="form-select" required>
                        <option value="male" {{ $teacher->user->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                        <option value="female" {{ $teacher->user->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select" required>
                        @foreach(['active'=>'نشط','on_leave'=>'إجازة','resigned'=>'مستقيل','terminated'=>'مفصول'] as $val=>$label)
                        <option value="{{ $val }}" {{ $teacher->status == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">المؤهل</label>
                    <input type="text" name="qualification" class="form-control" value="{{ old('qualification', $teacher->qualification) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">التخصص</label>
                    <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $teacher->specialization) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">الراتب</label>
                    <input type="number" name="salary" class="form-control" step="0.01" value="{{ old('salary', $teacher->salary) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">بدون فرع</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ $teacher->branch_id == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
                <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
