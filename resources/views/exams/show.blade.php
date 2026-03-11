@extends('layouts.app')
@section('title', $exam->title)
@section('page-title', $exam->title)
@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div><p class="text-xs text-gray-500">Total Marks</p><p class="text-xl font-bold text-gray-800">{{ $exam->total_marks }}</p></div>
            <div><p class="text-xs text-gray-500">Pass Marks</p><p class="text-xl font-bold text-gray-800">{{ $exam->passing_marks }}</p></div>
            <div><p class="text-xs text-gray-500">Duration</p><p class="text-xl font-bold text-gray-800">{{ $exam->duration_minutes }} min</p></div>
            <div><p class="text-xs text-gray-500">Questions</p><p class="text-xl font-bold text-gray-800">{{ $exam->questions->count() }}</p></div>
        </div>
    </div>

    @if(auth()->user()->hasAnyRole(['school_admin', 'teacher']))
    <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Results ({{ $exam->results->count() }})</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-2">Student</th><th class="text-left px-4 py-2">Score</th><th class="text-left px-4 py-2">Status</th></tr></thead>
                <tbody>
                    @forelse($exam->results as $result)
                    <tr class="border-b"><td class="px-4 py-2">{{ $result->student->user->name ?? 'N/A' }}</td><td class="px-4 py-2">{{ $result->total_score }}/{{ $exam->total_marks }}</td><td class="px-4 py-2"><span class="px-2 py-0.5 text-xs rounded-full {{ $result->isPassed() ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $result->isPassed() ? 'Passed' : 'Failed' }}</span></td></tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-4 text-gray-500">No results yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
