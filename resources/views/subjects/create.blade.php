@extends('layouts.app')
@section('title', 'Add Subject')
@section('page-title', 'Add New Subject')
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('subjects.store') }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject Name *</label><input type="text" name="name" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Arabic Name</label><input type="text" name="name_ar" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Code</label><input type="text" name="code" class="w-full px-4 py-2 border border-gray-200 rounded-xl" placeholder="e.g., MATH101"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('subjects.index') }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Create</button>
            </div>
        </form>
    </div>
</div>
@endsection
