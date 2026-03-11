@extends('layouts.app')
@section('title', 'Take Exam')
@section('page-title', $exam->title)
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-blue-50 rounded-xl p-4 mb-6 flex items-center justify-between">
        <span class="text-sm text-blue-700"><i class="fas fa-clock mr-1"></i>Duration: {{ $exam->duration_minutes }} minutes</span>
        <span class="text-sm text-blue-700">Total Marks: {{ $exam->total_marks }}</span>
    </div>

    <form method="POST" action="{{ route('exams.submit', $exam) }}">
        @csrf
        <input type="hidden" name="result_id" value="{{ $result->id }}">
        <div class="space-y-6">
            @foreach($questions as $index => $question)
            <div class="bg-white rounded-2xl shadow-sm border p-6">
                <div class="flex justify-between mb-3">
                    <h4 class="font-medium text-gray-800">Question {{ $index + 1 }}</h4>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $question->marks }} marks</span>
                </div>
                <p class="text-gray-700 mb-4">{{ $question->question }}</p>
                @if($question->type === 'multiple_choice' && $question->options)
                <div class="space-y-2">
                    @foreach($question->options as $opt)
                    <label class="flex items-center p-3 border rounded-xl hover:bg-blue-50 cursor-pointer">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $opt }}" class="mr-3">
                        <span class="text-sm text-gray-700">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @elseif($question->type === 'true_false')
                <div class="flex space-x-4">
                    <label class="flex items-center p-3 border rounded-xl hover:bg-blue-50 cursor-pointer"><input type="radio" name="answers[{{ $question->id }}]" value="true" class="mr-2"><span>True</span></label>
                    <label class="flex items-center p-3 border rounded-xl hover:bg-blue-50 cursor-pointer"><input type="radio" name="answers[{{ $question->id }}]" value="false" class="mr-2"><span>False</span></label>
                </div>
                @else
                <textarea name="answers[{{ $question->id }}]" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl" placeholder="Your answer..."></textarea>
                @endif
            </div>
            @endforeach
        </div>
        <div class="mt-6 text-center">
            <button type="submit" class="px-8 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 font-medium text-lg" onclick="return confirm('Are you sure you want to submit?')"><i class="fas fa-paper-plane mr-2"></i>Submit Exam</button>
        </div>
    </form>
</div>
@endsection
