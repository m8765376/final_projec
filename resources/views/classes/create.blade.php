@extends('layouts.app')
@section('title', 'Add Class')
@section('page-title', 'Add New Class')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('classes.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Class Name *</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., Grade 1-A"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Section</label><input type="text" name="section" value="{{ old('section') }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., A, B, C"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Branch *</label><select name="branch_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Academic Year *</label><select name="academic_year_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Grade Level</label><input type="number" name="grade_level" value="{{ old('grade_level') }}" min="1" max="12" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Capacity</label><input type="number" name="capacity" value="{{ old('capacity', 30) }}" min="1" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Room Number</label><input type="text" name="room_number" value="{{ old('room_number') }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('classes.index') }}" class="px-6 py-2 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Create Class</button>
            </div>
        </form>
    </div>
</div>
@endsection
