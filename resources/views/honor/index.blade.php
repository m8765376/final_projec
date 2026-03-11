@extends('layouts.app')
@section('title', 'Honor Roll')
@section('page-title', 'Honor Roll')
@section('content')
<div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl p-6 text-white mb-6">
    <div class="flex items-center space-x-4">
        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center"><i class="fas fa-trophy text-3xl"></i></div>
        <div><h2 class="text-2xl font-bold">Honor Roll</h2><p class="text-yellow-100">Celebrating the top performing students</p></div>
    </div>
</div>

@if(auth()->user()->hasAnyRole(['school_admin', 'branch_manager']))
<div class="bg-white rounded-2xl shadow-sm border p-4 mb-6">
    <form method="POST" action="{{ route('honor.generate') }}" class="flex flex-wrap gap-4">
        @csrf
        <select name="class_id" required class="px-4 py-2 border border-gray-200 rounded-xl text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
        <select name="academic_year_id" required class="px-4 py-2 border border-gray-200 rounded-xl text-sm"><option value="">Select Year</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->name }}</option>@endforeach</select>
        <button type="submit" class="px-6 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 text-sm font-medium"><i class="fas fa-magic mr-2"></i>Generate Honor Roll</button>
    </form>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($honorStudents as $hs)
    <div class="bg-white rounded-2xl shadow-sm border p-6 text-center">
        <div class="w-12 h-12 mx-auto mb-3 rounded-full flex items-center justify-center {{ $hs->rank <= 3 ? 'bg-yellow-100' : 'bg-blue-100' }}">
            <span class="font-bold {{ $hs->rank <= 3 ? 'text-yellow-600' : 'text-blue-600' }}">{{ $hs->rank }}</span>
        </div>
        <h4 class="font-semibold text-gray-800">{{ $hs->student->user->name ?? 'N/A' }}</h4>
        <p class="text-xs text-gray-500">{{ $hs->class->name ?? '' }}</p>
        <p class="text-lg font-bold text-blue-600 mt-2">GPA: {{ $hs->gpa }}%</p>
        <a href="{{ route('honor.certificate', $hs) }}" class="mt-3 inline-block text-xs bg-yellow-50 text-yellow-600 px-3 py-1 rounded-lg hover:bg-yellow-100"><i class="fas fa-certificate mr-1"></i>Generate Certificate</a>
    </div>
    @empty
    <div class="col-span-3 text-center py-8 text-gray-500">No honor students yet. Generate the honor roll above.</div>
    @endforelse
</div>
@if($honorStudents->hasPages())<div class="mt-6">{{ $honorStudents->links() }}</div>@endif
@endsection
