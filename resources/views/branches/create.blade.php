@extends('layouts.app')
@section('title', 'Add Branch')
@section('page-title', 'Add New Branch')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('branches.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">School *</label><select name="school_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($schools as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Branch Name *</label><input type="text" name="name" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">City</label><input type="text" name="city" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><input type="text" name="address" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('branches.index') }}" class="px-6 py-2 border border-gray-200 rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Create Branch</button>
            </div>
        </form>
    </div>
</div>
@endsection
