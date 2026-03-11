@extends('layouts.app')
@section('title', 'Student Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
        <p class="text-blue-100 text-sm">My GPA</p>
        <p class="text-3xl font-bold mt-1">{{ $gpa }}%</p>
    </div>
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white">
        <p class="text-green-100 text-sm">Attendance Rate</p>
        <p class="text-3xl font-bold mt-1">{{ $attendance_rate }}%</p>
    </div>
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl p-6 text-white">
        <p class="text-purple-100 text-sm">Class</p>
        <p class="text-xl font-bold mt-1">{{ $student->class->name ?? 'Not Assigned' }}</p>
    </div>
</div>

<!-- Recent Grades -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Grades</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="pb-3 font-medium">Subject</th>
                    <th class="pb-3 font-medium">Score</th>
                    <th class="pb-3 font-medium">Grade</th>
                    <th class="pb-3 font-medium">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $grade)
                <tr class="border-b border-gray-50">
                    <td class="py-3">{{ $grade->subject->name ?? 'N/A' }}</td>
                    <td class="py-3">{{ $grade->score }}/{{ $grade->max_score }}</td>
                    <td class="py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $grade->percentage >= 75 ? 'bg-green-100 text-green-700' : ($grade->percentage >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ $grade->letter_grade }}
                        </span>
                    </td>
                    <td class="py-3 text-gray-500">{{ $grade->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-4 text-gray-500">No grades yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Upcoming Exams -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Upcoming Exams</h3>
    <div class="space-y-3">
        @forelse($upcoming_exams as $exam)
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
            <div>
                <p class="font-medium text-gray-800">{{ $exam->title }}</p>
                <p class="text-xs text-gray-500">{{ $exam->subject->name ?? '' }} | {{ $exam->duration_minutes }} min</p>
            </div>
            <span class="text-sm text-blue-600">{{ $exam->start_time?->format('M d, H:i') }}</span>
        </div>
        @empty
        <p class="text-gray-500 text-sm text-center py-4">No upcoming exams.</p>
        @endforelse
    </div>
</div>
@endsection
