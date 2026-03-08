@extends('layouts.app')
@section('title', 'الامتحان: ' . $exam->title)

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $exam->title }}</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-info fs-6" id="timer">{{ $exam->duration_minutes }}:00</span>
            <span class="badge bg-primary">{{ $exam->total_marks }} درجة</span>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('exams.submit-attempt', $attempt) }}" id="examForm">
    @csrf
    @foreach($questions as $i => $question)
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between">
            <strong>السؤال {{ $i + 1 }} من {{ $questions->count() }}</strong>
            <span class="badge bg-secondary">{{ $question->marks }} درجة</span>
        </div>
        <div class="card-body">
            <p class="fs-5 mb-4">{{ $question->question }}</p>

            @if($question->type == 'multiple_choice')
            @foreach($question->options ?? [] as $j => $option)
            <div class="form-check mb-2">
                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="form-check-input" id="q{{ $question->id }}_{{ $j }}">
                <label class="form-check-label" for="q{{ $question->id }}_{{ $j }}">{{ $option }}</label>
            </div>
            @endforeach
            @elseif($question->type == 'true_false')
            <div class="form-check mb-2"><input type="radio" name="answers[{{ $question->id }}]" value="صح" class="form-check-input" id="q{{ $question->id }}_t"><label class="form-check-label" for="q{{ $question->id }}_t">صح</label></div>
            <div class="form-check mb-2"><input type="radio" name="answers[{{ $question->id }}]" value="خطأ" class="form-check-input" id="q{{ $question->id }}_f"><label class="form-check-label" for="q{{ $question->id }}_f">خطأ</label></div>
            @elseif($question->type == 'essay')
            <textarea name="answers[{{ $question->id }}]" class="form-control" rows="5" placeholder="اكتب إجابتك هنا..."></textarea>
            @else
            <input type="text" name="answers[{{ $question->id }}]" class="form-control" placeholder="اكتب إجابتك هنا...">
            @endif
        </div>
    </div>
    @endforeach

    <div class="text-center">
        <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('هل أنت متأكد من تسليم الامتحان؟')">
            <i class="fas fa-paper-plane"></i> تسليم الامتحان
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
let timeLeft = {{ $exam->duration_minutes }} * 60;
const timer = setInterval(() => {
    timeLeft--;
    const m = Math.floor(timeLeft / 60), s = timeLeft % 60;
    document.getElementById('timer').textContent = m + ':' + (s < 10 ? '0' : '') + s;
    if (timeLeft <= 60) document.getElementById('timer').classList.replace('bg-info', 'bg-danger');
    if (timeLeft <= 0) { clearInterval(timer); document.getElementById('examForm').submit(); }
}, 1000);
</script>
@endpush
