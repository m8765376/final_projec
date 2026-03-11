@extends('layouts.app')
@section('title', 'New Assignment')
@section('page-title', 'Create Assignment')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('assignments.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Title *</label><input type="text" name="title" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Class *</label><select name="class_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label><select name="subject_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Due Date *</label><input type="datetime-local" name="due_date" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Max Score</label><input type="number" name="max_score" value="100" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Attachment</label><input type="file" name="file" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Status</label><select name="status" class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="draft">Draft</option><option value="published">Published</option></select></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('assignments.index') }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-save mr-2"></i>Create</button>
            </div>
        </form>
    </div>
</div>
@endsection
