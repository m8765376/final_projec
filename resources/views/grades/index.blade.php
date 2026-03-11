@extends('layouts.app')
@section('title', 'Grades')
@section('page-title', 'Grades')

@section('content')
@include('components.table-header', ['title' => 'Grades', 'createRoute' => route('grades.create'), 'createLabel' => 'Add Grades'])

<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="class_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm">
            <option value="">All Classes</option>
            @foreach($classes as $class)<option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>@endforeach
        </select>
        <select name="subject_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm">
            <option value="">All Subjects</option>
            @foreach($subjects as $subject)<option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>@endforeach
        </select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl text-sm font-medium">Filter</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Student</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Subject</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Score</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Grade</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($grades as $grade)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $grade->student->user->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $grade->subject->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $grade->score }}/{{ $grade->max_score }} ({{ $grade->percentage }}%)</td>
                    <td class="px-6 py-4"><span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $grade->percentage >= 75 ? 'bg-green-100 text-green-700' : ($grade->percentage >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ $grade->letter_grade }}</span></td>
                    <td class="px-6 py-4 text-gray-500">{{ $grade->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No grades found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($grades->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $grades->links() }}</div>
    @endif
</div>
@endsection
