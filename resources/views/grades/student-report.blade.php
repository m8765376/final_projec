@extends('layouts.app')
@section('title', 'تقرير درجات الطالب')

@section('content')
<h4 class="mb-4"><i class="fas fa-chart-line"></i> تقرير درجات: {{ $student->user->name }}</h4>

@foreach($grades as $term => $termGrades)
<div class="card mb-4">
    <div class="card-header"><h6 class="mb-0">الفترة: {{ ['first'=>'الأولى','second'=>'الثانية','final'=>'النهائية'][$term] ?? $term }}</h6></div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>المادة</th><th>النصفي</th><th>النهائي</th><th>الواجبات</th><th>المشاركة</th><th>الإجمالي</th><th>التقدير</th></tr></thead>
            <tbody>
                @foreach($termGrades as $grade)
                <tr>
                    <td>{{ $grade->subject->name ?? '-' }}</td>
                    <td>{{ $grade->midterm_score ?? '-' }}</td>
                    <td>{{ $grade->final_score ?? '-' }}</td>
                    <td>{{ $grade->homework_score ?? '-' }}</td>
                    <td>{{ $grade->participation_score ?? '-' }}</td>
                    <td><strong>{{ $grade->total_score }}</strong></td>
                    <td><span class="badge bg-{{ $grade->total_score >= 60 ? 'success' : 'danger' }}">{{ $grade->grade_letter }}</span></td>
                </tr>
                @endforeach
                <tr class="table-light">
                    <td><strong>المعدل</strong></td>
                    <td colspan="4"></td>
                    <td><strong>{{ round($termGrades->avg('total_score'), 2) }}</strong></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endforeach

@if($grades->isEmpty())
<div class="card"><div class="card-body text-center text-muted py-5">لا توجد درجات مسجلة</div></div>
@endif
@endsection
