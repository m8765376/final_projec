@extends('layouts.app')
@section('title', 'Assignments')
@section('page-title', 'Assignments')
@section('content')
@if(auth()->user()->hasAnyRole(['school_admin', 'teacher']))
@include('components.table-header', ['title' => 'Assignments', 'createRoute' => route('assignments.create'), 'createLabel' => 'New Assignment'])
@else
<h2 class="text-2xl font-bold text-gray-800 mb-6">Assignments</h2>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($assignments as $assignment)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <span class="px-2 py-0.5 text-xs rounded-full {{ $assignment->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ ucfirst($assignment->status) }}</span>
            <span class="text-xs text-gray-500">{{ $assignment->due_date->format('M d, Y') }}</span>
        </div>
        <h3 class="font-semibold text-gray-800 mb-1">{{ $assignment->title }}</h3>
        <p class="text-xs text-gray-500">{{ $assignment->class->name ?? '' }} | {{ $assignment->subject->name ?? '' }}</p>
        @if($assignment->description)<p class="text-sm text-gray-600 mt-2">{{ Str::limit($assignment->description, 80) }}</p>@endif
        <div class="mt-4">
            <a href="{{ route('assignments.show', $assignment) }}" class="text-sm text-blue-600 hover:underline">View Details</a>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-8 text-gray-500">No assignments found.</div>
    @endforelse
</div>
@if($assignments->hasPages())<div class="mt-6">{{ $assignments->links() }}</div>@endif
@endsection
