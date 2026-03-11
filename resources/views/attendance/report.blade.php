@extends('layouts.app')
@section('title', 'Attendance Report')
@section('page-title', 'Attendance Report')

@section('content')
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="class_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Select Class</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
            @endforeach
        </select>
        <input type="date" name="start_date" value="{{ $startDate }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm">
        <input type="date" name="end_date" value="{{ $endDate }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm">
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl text-sm font-medium">Generate Report</button>
    </form>
</div>

@if($stats)
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Total</p><p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p></div>
    <div class="bg-green-50 rounded-xl p-4 text-center"><p class="text-green-600 text-xs">Present</p><p class="text-2xl font-bold text-green-700">{{ $stats['present'] }}</p></div>
    <div class="bg-red-50 rounded-xl p-4 text-center"><p class="text-red-600 text-xs">Absent</p><p class="text-2xl font-bold text-red-700">{{ $stats['absent'] }}</p></div>
    <div class="bg-yellow-50 rounded-xl p-4 text-center"><p class="text-yellow-600 text-xs">Late</p><p class="text-2xl font-bold text-yellow-700">{{ $stats['late'] }}</p></div>
    <div class="bg-blue-50 rounded-xl p-4 text-center"><p class="text-blue-600 text-xs">Rate</p><p class="text-2xl font-bold text-blue-700">{{ $stats['attendance_rate'] }}%</p></div>
</div>
@endif
@endsection
