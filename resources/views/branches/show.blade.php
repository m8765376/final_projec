@extends('layouts.app')
@section('title', $branch->name)
@section('page-title', $branch->name)
@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Students</p><p class="text-2xl font-bold">{{ $branch->students->count() }}</p></div>
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Teachers</p><p class="text-2xl font-bold">{{ $branch->teachers->count() }}</p></div>
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Classes</p><p class="text-2xl font-bold">{{ $branch->classes->count() }}</p></div>
</div>
<div class="bg-white rounded-2xl shadow-sm border p-6">
    <h3 class="font-semibold text-gray-800 mb-4">Branch Details</h3>
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">School</dt><dd class="text-gray-800 font-medium">{{ $branch->school->name }}</dd></div>
        <div><dt class="text-gray-500">Manager</dt><dd class="text-gray-800">{{ $branch->manager->name ?? 'N/A' }}</dd></div>
        <div><dt class="text-gray-500">Email</dt><dd class="text-gray-800">{{ $branch->email ?? 'N/A' }}</dd></div>
        <div><dt class="text-gray-500">Phone</dt><dd class="text-gray-800">{{ $branch->phone ?? 'N/A' }}</dd></div>
        <div><dt class="text-gray-500">City</dt><dd class="text-gray-800">{{ $branch->city ?? 'N/A' }}</dd></div>
        <div><dt class="text-gray-500">Address</dt><dd class="text-gray-800">{{ $branch->address ?? 'N/A' }}</dd></div>
    </dl>
</div>
@endsection
