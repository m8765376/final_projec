@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <a href="{{ route('reports.attendance') }}" class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-md transition text-center">
        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3"><i class="fas fa-clipboard-check text-green-600 text-2xl"></i></div>
        <h3 class="font-semibold text-gray-800">Attendance Report</h3>
        <p class="text-xs text-gray-500 mt-1">Track attendance rates and patterns</p>
    </a>
    <a href="{{ route('reports.grades') }}" class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-md transition text-center">
        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3"><i class="fas fa-chart-bar text-blue-600 text-2xl"></i></div>
        <h3 class="font-semibold text-gray-800">Grades Report</h3>
        <p class="text-xs text-gray-500 mt-1">Grade distribution and performance</p>
    </a>
    <a href="{{ route('reports.students') }}" class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-md transition text-center">
        <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3"><i class="fas fa-user-graduate text-purple-600 text-2xl"></i></div>
        <h3 class="font-semibold text-gray-800">Students Report</h3>
        <p class="text-xs text-gray-500 mt-1">Student demographics and stats</p>
    </a>
    <a href="{{ route('reports.branches') }}" class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-md transition text-center">
        <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-3"><i class="fas fa-code-branch text-orange-600 text-2xl"></i></div>
        <h3 class="font-semibold text-gray-800">Branches Report</h3>
        <p class="text-xs text-gray-500 mt-1">Branch-wise comparison</p>
    </a>
</div>
@endsection
