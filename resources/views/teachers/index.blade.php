@extends('layouts.app')
@section('title', 'Teachers')
@section('page-title', 'Teachers')

@section('content')
@include('components.table-header', ['title' => 'Teachers', 'createRoute' => route('teachers.create'), 'createLabel' => 'Add Teacher'])

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Teacher</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Specialization</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Subjects</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($teachers as $teacher)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 font-medium text-sm">{{ substr($teacher->user->name ?? '', 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $teacher->user->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $teacher->user->email ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $teacher->specialization ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        @foreach($teacher->subjects->take(3) as $subject)
                        <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-600 text-xs rounded-full mr-1">{{ $subject->name }}</span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $teacher->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($teacher->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('teachers.show', $teacher) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('teachers.edit', $teacher) }}" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No teachers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($teachers->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $teachers->links() }}</div>
    @endif
</div>
@endsection
