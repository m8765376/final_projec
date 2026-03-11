@extends('layouts.app')
@section('title', $class->name)
@section('page-title', $class->name)

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Students</p><p class="text-2xl font-bold text-gray-800">{{ $class->students->count() }}</p></div>
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Teachers</p><p class="text-2xl font-bold text-gray-800">{{ $class->teachers->count() }}</p></div>
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Capacity</p><p class="text-2xl font-bold text-gray-800">{{ $class->capacity }}</p></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Students</h3>
        <div class="space-y-2 max-h-96 overflow-y-auto">
            @forelse($class->students as $student)
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center"><span class="text-blue-600 text-xs font-medium">{{ substr($student->user->name ?? '', 0, 1) }}</span></div>
                    <span class="text-sm text-gray-700">{{ $student->user->name }}</span>
                </div>
                <a href="{{ route('students.show', $student) }}" class="text-blue-600 text-xs hover:underline">View</a>
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No students assigned.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Teachers</h3>
        <div class="space-y-2">
            @forelse($class->teachers as $teacher)
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                <span class="text-sm text-gray-700">{{ $teacher->user->name }}</span>
                @if($teacher->pivot->is_class_teacher)<span class="text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">Class Teacher</span>@endif
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No teachers assigned.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
