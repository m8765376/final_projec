@extends('layouts.app')
@section('title', 'Take Attendance')
@section('page-title', 'Take Attendance - ' . $class->name)

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">{{ $class->name }}</h3>
            <p class="text-sm text-gray-500">Date: {{ $date }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf
        <input type="hidden" name="class_id" value="{{ $class->id }}">
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">#</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">Student</th>
                        <th class="text-center px-4 py-3 font-medium text-green-600">Present</th>
                        <th class="text-center px-4 py-3 font-medium text-red-600">Absent</th>
                        <th class="text-center px-4 py-3 font-medium text-yellow-600">Late</th>
                        <th class="text-center px-4 py-3 font-medium text-blue-600">Excused</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-500">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($class->students as $index => $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <input type="hidden" name="attendance[{{ $index }}][student_id]" value="{{ $student->id }}">
                            <p class="font-medium text-gray-800">{{ $student->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $student->student_id }}</p>
                        </td>
                        @php $currentStatus = $existing[$student->id] ?? 'present'; @endphp
                        <td class="px-4 py-3 text-center"><input type="radio" name="attendance[{{ $index }}][status]" value="present" {{ $currentStatus === 'present' ? 'checked' : '' }} class="text-green-600"></td>
                        <td class="px-4 py-3 text-center"><input type="radio" name="attendance[{{ $index }}][status]" value="absent" {{ $currentStatus === 'absent' ? 'checked' : '' }} class="text-red-600"></td>
                        <td class="px-4 py-3 text-center"><input type="radio" name="attendance[{{ $index }}][status]" value="late" {{ $currentStatus === 'late' ? 'checked' : '' }} class="text-yellow-600"></td>
                        <td class="px-4 py-3 text-center"><input type="radio" name="attendance[{{ $index }}][status]" value="excused" {{ $currentStatus === 'excused' ? 'checked' : '' }} class="text-blue-600"></td>
                        <td class="px-4 py-3"><input type="text" name="attendance[{{ $index }}][notes]" class="w-full px-2 py-1 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="Optional"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('attendance.index') }}" class="px-6 py-2 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Save Attendance</button>
        </div>
    </form>
</div>
@endsection
