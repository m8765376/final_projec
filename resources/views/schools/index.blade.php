@extends('layouts.app')
@section('title', 'Schools')
@section('page-title', 'Schools')

@section('content')
@include('components.table-header', ['title' => 'Schools', 'createRoute' => route('schools.create'), 'createLabel' => 'Add School'])

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">School</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Type</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">City</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($schools as $school)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-school text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $school->name }}</p>
                                <p class="text-xs text-gray-500">{{ $school->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ ucfirst($school->type) }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $school->city ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $school->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($school->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('schools.show', $school) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('schools.edit', $school) }}" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No schools found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($schools->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $schools->links() }}</div>
    @endif
</div>
@endsection
