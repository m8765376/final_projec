@extends('layouts.app')
@section('title', 'تسجيل الحضور')

@section('content')
<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-clipboard-check"></i> تسجيل الحضور</h5></div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">الفصل</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <option value="">اختر الفصل</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">التاريخ</label>
                <input type="date" name="date" class="form-control" value="{{ request('date', $date) }}">
            </div>
        </form>

        @if($students->count() > 0)
        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">
            <input type="hidden" name="date" value="{{ request('date', $date) }}">

            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>#</th><th>الطالب</th><th>حاضر</th><th>غائب</th><th>متأخر</th><th>مستأذن</th><th>ملاحظات</th></tr></thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <input type="hidden" name="attendance[{{ $i }}][student_id]" value="{{ $student->id }}">
                                <strong>{{ $student->user->name }}</strong>
                            </td>
                            <td><input type="radio" name="attendance[{{ $i }}][status]" value="present" class="form-check-input" checked></td>
                            <td><input type="radio" name="attendance[{{ $i }}][status]" value="absent" class="form-check-input"></td>
                            <td><input type="radio" name="attendance[{{ $i }}][status]" value="late" class="form-check-input"></td>
                            <td><input type="radio" name="attendance[{{ $i }}][status]" value="excused" class="form-check-input"></td>
                            <td><input type="text" name="attendance[{{ $i }}][notes]" class="form-control form-control-sm" placeholder="ملاحظة"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الحضور</button>
                <button type="button" class="btn btn-success" onclick="setAll('present')"><i class="fas fa-check-double"></i> تحضير الكل</button>
            </div>
        </form>
        @endif
    </div>
</div>

<!-- QR Scanner Section -->
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-qrcode"></i> مسح QR Code للحضور</h5></div>
    <div class="card-body text-center">
        <div id="qr-reader" style="width: 300px; margin: 0 auto;"></div>
        <div id="qr-result" class="mt-3"></div>
        <p class="text-muted mt-2">وجّه الكاميرا نحو رمز QR الخاص بالطالب</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setAll(status) {
    document.querySelectorAll('input[type="radio"][value="' + status + '"]').forEach(r => r.checked = true);
}
</script>
@endpush
