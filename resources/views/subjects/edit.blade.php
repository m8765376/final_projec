@extends('layouts.app')
@section('title', 'Edit Subject')
@section('page-title', 'Edit Subject')
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('subjects.update', $subject) }}">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Name *</label><input type="text" name="name" value="{{ $subject->name }}" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Arabic Name</label><input type="text" name="name_ar" value="{{ $subject->name_ar }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Code</label><input type="text" name="code" value="{{ $subject->code }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl">{{ $subject->description }}</textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Status</label><select name="status" class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="active" {{ $subject->status === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ $subject->status === 'inactive' ? 'selected' : '' }}>Inactive</option></select></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('subjects.index') }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
