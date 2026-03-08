@extends('layouts.app')
@section('title', 'الطلاب الضعاف')

@section('content')
<h4 class="mb-4"><i class="fas fa-exclamation-triangle text-danger"></i> الطلاب ذوو الأداء المنخفض</h4>
<div class="alert alert-info"><i class="fas fa-bell"></i> تم إرسال تنبيهات تلقائية لجميع الطلاب الضعاف</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>الطالب</th><th>المعدل</th><th>الحالة</th><th>إجراء</th></tr></thead>
            <tbody>
                @forelse($weakStudents as $record)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $record->student->user->name ?? '-' }}</td>
                    <td>
                        <div class="progress" style="height:20px;width:150px"><div class="progress-bar bg-danger" style="width:{{ round($record->avg_score) }}%">{{ round($record->avg_score, 1) }}%</div></div>
                    </td>
                    <td><span class="badge bg-danger">يحتاج متابعة</span></td>
                    <td>
                        @if($record->student)
                        <a href="{{ route('ai.analyze-student') }}?student_id={{ $record->student_id }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-chart-pie"></i> تحليل
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-success"><i class="fas fa-check-circle fa-2x mb-2"></i><br>لا يوجد طلاب ضعاف - جميع الطلاب بمعدل جيد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
