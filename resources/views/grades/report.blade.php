@extends('layouts.app')
@section('title', 'Grade Rankings')
@section('page-title', 'Class Rankings')
@section('content')
<div class="bg-white rounded-2xl p-4 shadow-sm border mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="class_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
        <select name="academic_year_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm"><option value="">Select Year</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}" {{ request('academic_year_id') == $ay->id ? 'selected' : '' }}>{{ $ay->name }}</option>@endforeach</select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl text-sm font-medium">View Rankings</button>
    </form>
</div>
@if($rankings->count() > 0)
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50"><tr><th class="text-left px-6 py-3 font-medium text-gray-500">Rank</th><th class="text-left px-6 py-3 font-medium text-gray-500">Student</th><th class="text-left px-6 py-3 font-medium text-gray-500">GPA</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($rankings as $item)
            <tr class="{{ $item['rank'] <= 3 ? 'bg-yellow-50' : '' }}"><td class="px-6 py-3"><span class="font-bold {{ $item['rank'] <= 3 ? 'text-yellow-600' : 'text-gray-600' }}">{{ $item['rank'] }}</span></td><td class="px-6 py-3 font-medium text-gray-800">{{ $item['student']->user->name ?? 'N/A' }}</td><td class="px-6 py-3 font-medium text-blue-600">{{ $item['gpa'] }}%</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
