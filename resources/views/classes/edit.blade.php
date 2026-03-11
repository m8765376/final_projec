@extends('layouts.app')
@section('title', 'Edit Class')
@section('page-title', 'Edit Class')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('classes.update', $class) }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Name *</label><input type="text" name="name" value="{{ old('name', $class->name) }}" required class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Section</label><input type="text" name="section" value="{{ old('section', $class->section) }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Branch *</label><select name="branch_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl">@foreach($branches as $b)<option value="{{ $b->id }}" {{ $class->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Capacity</label><input type="number" name="capacity" value="{{ old('capacity', $class->capacity) }}" min="1" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Room</label><input type="text" name="room_number" value="{{ old('room_number', $class->room_number) }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Status</label><select name="status" class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="active" {{ $class->status === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ $class->status === 'inactive' ? 'selected' : '' }}>Inactive</option></select></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('classes.show', $class) }}" class="px-6 py-2 border border-gray-200 rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
