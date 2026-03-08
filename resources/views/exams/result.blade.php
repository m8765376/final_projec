@extends('layouts.app')
@section('title', 'نتيجة الامتحان')

@section('content')
<div class="card mb-4">
    <div class="card-body text-center">
        <h4>{{ $attempt->exam->title }}</h4>
        <div class="row g-4 mt-3">
            <div class="col-md-3"><div class="stat-card"><div class="stat-value {{ $attempt->percentage >= 50 ? 'text-success' : 'text-danger' }}">{{ $attempt->total_score }}/{{ $attempt->exam->total_marks }}</div><div class="stat-label">الدرجة</div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-value text-primary">{{ $attempt->percentage }}%</div><div class="stat-label">النسبة</div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-value text-info">{{ $attempt->answers->where('is_correct', true)->count() }}</div><div class="stat-label">إجابات صحيحة</div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-value {{ $attempt->percentage >= $attempt->exam->passing_marks ? 'text-success' : 'text-danger' }}">{{ $attempt->percentage >= 50 ? 'ناجح' : 'راسب' }}</div><div class="stat-label">النتيجة</div></div></div>
        </div>
    </div>
</div>

@foreach($attempt->answers as $answer)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <strong>{{ $answer->question->question }}</strong>
            @if($answer->is_correct !== null)
            <span class="badge bg-{{ $answer->is_correct ? 'success' : 'danger' }}">{{ $answer->is_correct ? 'صحيح' : 'خطأ' }} ({{ $answer->score }}/{{ $answer->question->marks }})</span>
            @endif
        </div>
        <p><strong>إجابتك:</strong> {{ $answer->answer }}</p>
        @if($answer->question->correct_answer)<p class="text-success"><strong>الإجابة الصحيحة:</strong> {{ $answer->question->correct_answer }}</p>@endif
        @if($answer->question->explanation)<p class="text-muted"><strong>التفسير:</strong> {{ $answer->question->explanation }}</p>@endif
    </div>
</div>
@endforeach
@endsection
