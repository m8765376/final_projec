@extends('layouts.app')
@section('title', 'Subjects')
@section('page-title', 'Subjects')
@section('content')
@include('components.table-header', ['title' => 'Subjects', 'createRoute' => route('subjects.create'), 'createLabel' => 'Add Subject'])
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($subjects as $subject)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center"><i class="fas fa-book text-indigo-600"></i></div>
            <span class="px-2 py-0.5 text-xs rounded-full {{ $subject->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($subject->status) }}</span>
        </div>
        <h3 class="font-semibold text-gray-800">{{ $subject->name }}</h3>
        @if($subject->code)<p class="text-xs text-gray-500 mt-1">Code: {{ $subject->code }}</p>@endif
        @if($subject->description)<p class="text-sm text-gray-600 mt-2">{{ Str::limit($subject->description, 80) }}</p>@endif
        <div class="mt-4 flex space-x-2">
            <a href="{{ route('subjects.edit', $subject) }}" class="text-xs bg-yellow-50 text-yellow-600 px-3 py-1 rounded-lg hover:bg-yellow-100"><i class="fas fa-edit mr-1"></i>Edit</a>
            <form method="POST" action="{{ route('subjects.destroy', $subject) }}" onsubmit="return confirm('Delete this subject?')">@csrf @method('DELETE')<button class="text-xs bg-red-50 text-red-600 px-3 py-1 rounded-lg hover:bg-red-100"><i class="fas fa-trash mr-1"></i>Delete</button></form>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-8 text-gray-500">No subjects found.</div>
    @endforelse
</div>
@if($subjects->hasPages())<div class="mt-6">{{ $subjects->links() }}</div>@endif
@endsection
