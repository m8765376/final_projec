@extends('layouts.app')
@section('title', 'Exams')
@section('page-title', 'Exams')
@section('content')
@if(auth()->user()->hasAnyRole(['school_admin', 'teacher']))
@include('components.table-header', ['title' => 'Exams', 'createRoute' => route('exams.create'), 'createLabel' => 'Create Exam'])
@else
<h2 class="text-2xl font-bold text-gray-800 mb-6">Exams</h2>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($exams as $exam)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <span class="px-2 py-0.5 text-xs rounded-full {{ $exam->status === 'active' ? 'bg-green-100 text-green-700' : ($exam->status === 'published' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">{{ ucfirst($exam->status) }}</span>
            <span class="text-xs text-gray-500">{{ $exam->duration_minutes }} min</span>
        </div>
        <h3 class="font-semibold text-gray-800 mb-1">{{ $exam->title }}</h3>
        <p class="text-xs text-gray-500">{{ $exam->class->name ?? '' }} | {{ $exam->subject->name ?? '' }}</p>
        <p class="text-xs text-gray-500 mt-1">Total: {{ $exam->total_marks }} marks | Pass: {{ $exam->passing_marks }}</p>
        <div class="mt-4 flex space-x-2">
            <a href="{{ route('exams.show', $exam) }}" class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-100">Details</a>
            @if(auth()->user()->hasRole('student') && $exam->status === 'active')
            <a href="{{ route('exams.take', $exam) }}" class="text-xs bg-green-50 text-green-600 px-3 py-1 rounded-lg hover:bg-green-100">Take Exam</a>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-8 text-gray-500">No exams found.</div>
    @endforelse
</div>
@if($exams->hasPages())<div class="mt-6">{{ $exams->links() }}</div>@endif
@endsection
