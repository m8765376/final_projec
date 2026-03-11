@extends('layouts.app')
@section('title', 'Attendance')
@section('page-title', 'Attendance')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Attendance</h2>
    <a href="{{ route('attendance.qr-scan') }}" class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 text-sm font-medium">
        <i class="fas fa-qrcode mr-2"></i> QR Scan
    </a>
</div>

<!-- Date selector -->
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex items-center gap-4">
        <input type="date" name="date" value="{{ $date }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-sm">Select Date</button>
    </form>
</div>

<!-- Classes Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($classes as $class)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">{{ $class->name }}</h3>
            <span class="text-sm text-gray-500">{{ $class->students_count }} students</span>
        </div>
        <a href="{{ route('attendance.create', ['class_id' => $class->id, 'date' => $date]) }}"
           class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 text-sm font-medium w-full justify-center">
            <i class="fas fa-clipboard-check mr-2"></i> Take Attendance
        </a>
    </div>
    @empty
    <div class="col-span-3 text-center py-8 text-gray-500">No active classes found.</div>
    @endforelse
</div>
@endsection
