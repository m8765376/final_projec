@extends('layouts.app')
@section('title', 'Branches Report')
@section('page-title', 'Branches Report')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($branches as $branch)
    <div class="bg-white rounded-2xl p-6 shadow-sm border">
        <h3 class="font-semibold text-gray-800 mb-4">{{ $branch->name }}</h3>
        <div class="grid grid-cols-3 gap-2 text-center">
            <div class="bg-blue-50 rounded-xl p-3"><p class="text-xs text-gray-500">Students</p><p class="text-lg font-bold text-blue-600">{{ $branch->students_count }}</p></div>
            <div class="bg-green-50 rounded-xl p-3"><p class="text-xs text-gray-500">Teachers</p><p class="text-lg font-bold text-green-600">{{ $branch->teachers_count }}</p></div>
            <div class="bg-purple-50 rounded-xl p-3"><p class="text-xs text-gray-500">Classes</p><p class="text-lg font-bold text-purple-600">{{ $branch->classes_count }}</p></div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-8 text-gray-500">No branches found.</div>
    @endforelse
</div>
@endsection
