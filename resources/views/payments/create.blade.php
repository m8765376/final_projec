@extends('layouts.app')
@section('title', 'فاتورة جديدة')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-plus"></i> إنشاء فاتورة جديدة</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">الطالب</label><select name="student_id" class="form-select" required><option value="">اختر</option>@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->user->name }} ({{ $s->student_id }})</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">هيكل الرسوم</label><select name="fee_structure_id" class="form-select"><option value="">اختياري</option>@foreach($feeStructures as $f)<option value="{{ $f->id }}">{{ $f->name }} - {{ $f->amount }} ر.س</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">المبلغ</label><input type="number" name="amount" class="form-control" step="0.01" required></div>
                <div class="col-md-4"><label class="form-label">الخصم</label><input type="number" name="discount" class="form-control" step="0.01" value="0"></div>
                <div class="col-md-4"><label class="form-label">تاريخ الاستحقاق</label><input type="date" name="due_date" class="form-control" required></div>
                <div class="col-12"><label class="form-label">ملاحظات</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> إنشاء الفاتورة</button></div>
        </form>
    </div>
</div>
@endsection
