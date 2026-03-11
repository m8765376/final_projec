@extends('layouts.app')
@section('title', 'Add Grades')
@section('page-title', 'Add Grades')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <form method="POST" action="{{ route('grades.store') }}" x-data="{ classId: '{{ request('class_id') }}', students: [] }">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Class *</label>
                <select name="class_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)<option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label>
                <select name="subject_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year *</label>
                <input type="hidden" name="academic_year_id" value="1">
                <input type="text" value="Current Year" disabled class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm bg-gray-50">
            </div>
        </div>

        @if($students->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">#</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">Student</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">Score *</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">Max Score</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $index => $student)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <input type="hidden" name="grades[{{ $index }}][student_id]" value="{{ $student->id }}">
                            <span class="font-medium text-gray-800">{{ $student->user->name }}</span>
                        </td>
                        <td class="px-4 py-3"><input type="number" name="grades[{{ $index }}][score]" required step="0.01" min="0" class="w-24 px-2 py-1 border border-gray-200 rounded-lg text-sm"></td>
                        <td class="px-4 py-3"><input type="number" name="grades[{{ $index }}][max_score]" value="100" required step="0.01" min="1" class="w-24 px-2 py-1 border border-gray-200 rounded-lg text-sm"></td>
                        <td class="px-4 py-3"><input type="text" name="grades[{{ $index }}][remarks]" class="w-full px-2 py-1 border border-gray-200 rounded-lg text-sm" placeholder="Optional"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Save Grades</button>
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Select a class to load students.</p>
        @endif
    </form>
</div>
@endsection
