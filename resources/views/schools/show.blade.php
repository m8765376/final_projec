@extends('layouts.app')
@section('title', $school->name)
@section('page-title', $school->name)

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Students</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_students'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Teachers</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_teachers'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Branches</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_branches'] }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Classes</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_classes'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">School Information</h3>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd class="text-gray-800">{{ $school->email }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd class="text-gray-800">{{ $school->phone ?? 'N/A' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">City</dt><dd class="text-gray-800">{{ $school->city ?? 'N/A' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Type</dt><dd class="text-gray-800">{{ ucfirst($school->type) }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd><span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $school->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($school->status) }}</span></dd></div>
        </dl>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Branches</h3>
        <div class="space-y-2">
            @forelse($school->branches as $branch)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <span class="font-medium text-gray-800 text-sm">{{ $branch->name }}</span>
                <span class="px-2 py-0.5 text-xs rounded-full {{ $branch->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($branch->status) }}</span>
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No branches yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
