@extends('layouts.app')
@section('title', 'Branches')
@section('page-title', 'Branches')

@section('content')
@include('components.table-header', ['title' => 'Branches', 'createRoute' => route('branches.create'), 'createLabel' => 'Add Branch'])

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Branch</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">School</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Manager</th>
                    <th class="text-left px-6 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-right px-6 py-3 font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($branches as $branch)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4"><p class="font-medium text-gray-800">{{ $branch->name }}</p><p class="text-xs text-gray-500">{{ $branch->city ?? '' }}</p></td>
                    <td class="px-6 py-4 text-gray-600">{{ $branch->school->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $branch->manager->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs font-medium rounded-full {{ $branch->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($branch->status) }}</span></td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('branches.show', $branch) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('branches.edit', $branch) }}" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No branches found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($branches->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $branches->links() }}</div>@endif
</div>
@endsection
