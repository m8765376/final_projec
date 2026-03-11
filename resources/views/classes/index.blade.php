@extends('layouts.app')
@section('title', 'Classes')
@section('page-title', 'Classes')

@section('content')
@include('components.table-header', ['title' => 'Classes', 'createRoute' => route('classes.create'), 'createLabel' => 'Add Class'])

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Class</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Branch</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Students</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Capacity</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($classes as $class)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4"><p class="font-medium text-gray-800">{{ $class->name }}</p><p class="text-xs text-gray-500">{{ $class->section ?? '' }} | Room: {{ $class->room_number ?? 'N/A' }}</p></td>
                    <td class="px-6 py-4 text-gray-600">{{ $class->branch->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $class->students_count }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $class->capacity }}</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-medium rounded-full {{ $class->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($class->status) }}</span></td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('classes.show', $class) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('classes.edit', $class) }}" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No classes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($classes->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $classes->links() }}</div>@endif
</div>
@endsection
