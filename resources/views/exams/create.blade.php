@extends('layouts.app')
@section('title', 'Create Exam')
@section('page-title', 'Create Exam')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('exams.store') }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Title *</label><input type="text" name="title" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Class *</label><select name="class_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label><select name="subject_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
                <div class="grid grid-cols-3 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Duration (min) *</label><input type="number" name="duration_minutes" value="60" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Total Marks *</label><input type="number" name="total_marks" value="100" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Pass Marks *</label><input type="number" name="passing_marks" value="50" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label><input type="datetime-local" name="start_time" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">End Time</label><input type="datetime-local" name="end_time" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                </div>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center"><input type="checkbox" name="shuffle_questions" value="1" class="rounded mr-2"><span class="text-sm text-gray-700">Shuffle Questions</span></label>
                    <label class="flex items-center"><input type="checkbox" name="show_result" value="1" checked class="rounded mr-2"><span class="text-sm text-gray-700">Show Result</span></label>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('exams.index') }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Create & Add Questions</button>
            </div>
        </form>
    </div>
</div>
@endsection
