@extends('layouts.app')
@section('title', 'Edit Branch')
@section('page-title', 'Edit Branch')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('branches.update', $branch) }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Name *</label><input type="text" name="name" value="{{ $branch->name }}" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ $branch->email }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="{{ $branch->phone }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">City</label><input type="text" name="city" value="{{ $branch->city }}" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Status</label><select name="status" class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="active" {{ $branch->status === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ $branch->status === 'inactive' ? 'selected' : '' }}>Inactive</option></select></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('branches.show', $branch) }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
