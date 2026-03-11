@extends('layouts.app')
@section('title', $assignment->title)
@section('page-title', 'Assignment Details')
@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $assignment->title }}</h2>
        <div class="flex flex-wrap gap-3 text-sm text-gray-500 mb-4">
            <span><i class="fas fa-door-open mr-1"></i>{{ $assignment->class->name ?? '' }}</span>
            <span><i class="fas fa-book mr-1"></i>{{ $assignment->subject->name ?? '' }}</span>
            <span><i class="fas fa-user mr-1"></i>{{ $assignment->teacher->user->name ?? '' }}</span>
            <span><i class="fas fa-calendar mr-1"></i>Due: {{ $assignment->due_date->format('M d, Y H:i') }}</span>
            <span class="px-2 py-0.5 rounded-full text-xs {{ $assignment->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ ucfirst($assignment->status) }}</span>
        </div>
        @if($assignment->description)<div class="text-gray-600 mb-4">{{ $assignment->description }}</div>@endif
        @if($assignment->file_path)<a href="{{ asset('storage/' . $assignment->file_path) }}" class="text-blue-600 text-sm hover:underline"><i class="fas fa-paperclip mr-1"></i>Download Attachment</a>@endif
    </div>

    @if(auth()->user()->hasRole('student'))
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Submit Assignment</h3>
        <form method="POST" action="{{ route('assignments.submit', $assignment) }}" enctype="multipart/form-data">
            @csrf
            <textarea name="content" rows="4" placeholder="Write your answer..." class="w-full px-4 py-2 border border-gray-200 rounded-xl mb-4"></textarea>
            <input type="file" name="file" class="mb-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-upload mr-2"></i>Submit</button>
        </form>
    </div>
    @endif

    @if(auth()->user()->hasAnyRole(['school_admin', 'teacher']))
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Submissions ({{ $assignment->submissions->count() }})</h3>
        <div class="space-y-3">
            @forelse($assignment->submissions as $sub)
            <div class="border border-gray-200 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-medium text-gray-800">{{ $sub->student->user->name ?? 'N/A' }}</span>
                    <span class="text-xs text-gray-500">{{ $sub->submitted_at->format('M d, H:i') }}</span>
                </div>
                @if($sub->content)<p class="text-sm text-gray-600 mb-2">{{ Str::limit($sub->content, 200) }}</p>@endif
                @if(!$sub->score)
                <form method="POST" action="{{ route('submissions.grade', $sub) }}" class="flex gap-2 mt-2">
                    @csrf
                    <input type="number" name="score" step="0.01" min="0" max="{{ $assignment->max_score }}" placeholder="Score" required class="w-24 px-2 py-1 border rounded-lg text-sm">
                    <input type="text" name="feedback" placeholder="Feedback" class="flex-1 px-2 py-1 border rounded-lg text-sm">
                    <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm">Grade</button>
                </form>
                @else
                <p class="text-sm text-green-600 font-medium">Score: {{ $sub->score }}/{{ $assignment->max_score }}</p>
                @endif
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No submissions yet.</p>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endsection
