@extends('layouts.app')
@section('title', 'Student Details')
@section('page-title', 'Student Details')

@section('content')
<div class="max-w-4xl">
    <!-- Student Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-600 font-bold text-2xl">{{ substr($student->user->name ?? 'S', 0, 1) }}</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $student->user->name }}</h2>
                    <p class="text-gray-500">{{ $student->student_id }} | {{ $student->user->email }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded-full {{ $student->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($student->status) }}
                    </span>
                </div>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-3">
                <a href="{{ route('students.edit', $student) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 text-sm">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('ai.analyze-student', $student) }}">
                    @csrf
                    <button class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 text-sm">
                        <i class="fas fa-brain mr-1"></i> AI Analysis
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white text-center">
            <p class="text-blue-100 text-sm">GPA</p>
            <p class="text-2xl font-bold">{{ $gpa }}%</p>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white text-center">
            <p class="text-green-100 text-sm">Attendance</p>
            <p class="text-2xl font-bold">{{ $attendanceRate }}%</p>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white text-center">
            <p class="text-purple-100 text-sm">Class</p>
            <p class="text-lg font-bold">{{ $student->class->name ?? 'N/A' }}</p>
        </div>
    </div>

    <!-- Details -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Personal Information</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Date of Birth</dt><dd class="text-gray-800">{{ $student->date_of_birth?->format('M d, Y') ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Gender</dt><dd class="text-gray-800">{{ ucfirst($student->gender ?? 'N/A') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">National ID</dt><dd class="text-gray-800">{{ $student->national_id ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Blood Group</dt><dd class="text-gray-800">{{ $student->blood_group ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Address</dt><dd class="text-gray-800">{{ $student->address ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Admission Date</dt><dd class="text-gray-800">{{ $student->admission_date?->format('M d, Y') ?? 'N/A' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Parent Information</h3>
            @if($student->parent)
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Name</dt><dd class="text-gray-800">{{ $student->parent->user->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd class="text-gray-800">{{ $student->parent->user->email ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd class="text-gray-800">{{ $student->parent->user->phone ?? 'N/A' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Occupation</dt><dd class="text-gray-800">{{ $student->parent->occupation ?? 'N/A' }}</dd></div>
            </dl>
            @else
            <p class="text-gray-500 text-sm">No parent information available.</p>
            @endif
        </div>
    </div>

    <!-- Recent Grades -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-6">
        <h3 class="font-semibold text-gray-800 mb-4">Recent Grades</h3>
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
                    @forelse($student->grades->take(10) as $grade)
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
</div>
@endsection
