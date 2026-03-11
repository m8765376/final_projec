@extends('layouts.app')
@section('title', 'Exam Result')
@section('page-title', 'Exam Result')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border p-8 text-center mb-6">
        <div class="w-20 h-20 mx-auto mb-4 rounded-full flex items-center justify-center {{ $result->isPassed() ? 'bg-green-100' : 'bg-red-100' }}">
            <i class="fas {{ $result->isPassed() ? 'fa-check text-green-600' : 'fa-times text-red-600' }} text-3xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $result->isPassed() ? 'Congratulations! You Passed!' : 'You Did Not Pass' }}</h2>
        <p class="text-gray-500">{{ $exam->title }}</p>
        <div class="mt-6 grid grid-cols-3 gap-4">
            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Score</p><p class="text-xl font-bold text-gray-800">{{ $result->total_score }}/{{ $exam->total_marks }}</p></div>
            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Correct</p><p class="text-xl font-bold text-green-600">{{ $result->correct_answers }}</p></div>
            <div class="bg-gray-50 rounded-xl p-3"><p class="text-xs text-gray-500">Wrong</p><p class="text-xl font-bold text-red-600">{{ $result->wrong_answers }}</p></div>
        </div>
    </div>
    <a href="{{ route('exams.index') }}" class="block text-center text-blue-600 hover:underline">Back to Exams</a>
</div>
@endsection
