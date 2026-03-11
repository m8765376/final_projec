@extends('layouts.app')
@section('title', 'Teacher Details')
@section('page-title', 'Teacher Details')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                <span class="text-green-600 font-bold text-2xl">{{ substr($teacher->user->name ?? 'T', 0, 1) }}</span>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $teacher->user->name }}</h2>
                <p class="text-gray-500">{{ $teacher->user->email }} | {{ $teacher->specialization ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Information</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Qualification</dt><dd class="text-gray-800">{{ $teacher->qualification ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Join Date</dt><dd class="text-gray-800">{{ $teacher->join_date?->format('M d, Y') ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Branch</dt><dd class="text-gray-800">{{ $teacher->branch->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd><span class="px-2 py-0.5 text-xs rounded-full {{ $teacher->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($teacher->status) }}</span></dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Subjects</h3>
            <div class="flex flex-wrap gap-2">
                @forelse($teacher->subjects as $subject)
                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-sm">{{ $subject->name }}</span>
                @empty
                <p class="text-gray-500 text-sm">No subjects assigned.</p>
                @endforelse
            </div>
            <h3 class="font-semibold text-gray-800 mt-6 mb-4">Classes</h3>
            <div class="space-y-2">
                @forelse($teacher->classes as $class)
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-700">{{ $class->name }}</span>
                    <span class="text-xs text-gray-500">{{ $class->students->count() }} students</span>
                </div>
                @empty
                <p class="text-gray-500 text-sm">No classes assigned.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
