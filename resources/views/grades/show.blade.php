@extends('layouts.app')
@section('title', 'Grade Details')
@section('page-title', 'Grade Details')
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <dl class="space-y-4 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Student</dt><dd class="text-gray-800 font-medium">{{ $grade->student->user->name ?? 'N/A' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Subject</dt><dd class="text-gray-800">{{ $grade->subject->name ?? 'N/A' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Class</dt><dd class="text-gray-800">{{ $grade->class->name ?? 'N/A' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Score</dt><dd class="text-gray-800 font-medium">{{ $grade->score }}/{{ $grade->max_score }} ({{ $grade->percentage }}%)</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Letter Grade</dt><dd><span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $grade->percentage >= 75 ? 'bg-green-100 text-green-700' : ($grade->percentage >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ $grade->letter_grade }}</span></dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Teacher</dt><dd class="text-gray-800">{{ $grade->teacher->user->name ?? 'N/A' }}</dd></div>
            @if($grade->remarks)<div class="flex justify-between"><dt class="text-gray-500">Remarks</dt><dd class="text-gray-800">{{ $grade->remarks }}</dd></div>@endif
        </dl>
    </div>
</div>
@endsection
