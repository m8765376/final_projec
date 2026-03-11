@extends('layouts.app')
@section('title', 'Parent Dashboard')
@section('page-title', 'Parent Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">My Children</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($children as $child)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-graduate text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">{{ $child->user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $child->class->name ?? 'Not Assigned' }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-500">GPA</p>
                    <p class="text-lg font-bold text-blue-600">{{ $child->calculateGPA() }}%</p>
                </div>
                <div class="bg-green-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-500">Attendance</p>
                    <p class="text-lg font-bold text-green-600">{{ $child->getAttendanceRate() }}%</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-2 text-center py-8">No children registered.</p>
        @endforelse
    </div>
</div>
@endsection
