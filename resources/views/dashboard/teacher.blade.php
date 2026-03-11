@extends('layouts.app')
@section('title', 'Teacher Dashboard')
@section('page-title', 'Teacher Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">My Classes</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $classes->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-door-open text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Students</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $total_students }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-graduate text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Assignments</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $assignments->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-tasks text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- My Classes -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">My Classes</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($classes as $class)
        <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
            <h4 class="font-medium text-gray-800">{{ $class->name }}</h4>
            <p class="text-sm text-gray-500">{{ $class->students->count() }} students</p>
            <div class="mt-3 flex space-x-2">
                <a href="{{ route('attendance.create', ['class_id' => $class->id]) }}" class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-100">Attendance</a>
                <a href="{{ route('grades.create', ['class_id' => $class->id]) }}" class="text-xs bg-green-50 text-green-600 px-3 py-1 rounded-lg hover:bg-green-100">Grades</a>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-sm col-span-3 text-center py-4">No classes assigned.</p>
        @endforelse
    </div>
</div>
@endsection
