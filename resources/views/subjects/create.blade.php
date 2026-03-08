@extends('layouts.app')
@section('title', 'إضافة مادة')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-plus"></i> إضافة مادة جديدة</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('subjects.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">اسم المادة</label><input type="text" name="name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">الكود</label><input type="text" name="code" class="form-control" placeholder="MATH101"></div>
                <div class="col-md-12"><label class="form-label">الوصف</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                <div class="col-md-6"><label class="form-label">الساعات المعتمدة</label><input type="number" name="credit_hours" class="form-control" value="1" min="1"></div>
                <div class="col-md-6"><label class="form-label">النوع</label><select name="type" class="form-select"><option value="required">إجبارية</option><option value="elective">اختيارية</option></select></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button><a href="{{ route('subjects.index') }}" class="btn btn-secondary ms-2">إلغاء</a></div>
        </form>
    </div>
</div>
@endsection
