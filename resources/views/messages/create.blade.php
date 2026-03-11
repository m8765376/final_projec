@extends('layouts.app')
@section('title', 'Compose Message')
@section('page-title', 'Compose Message')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <form method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">To *</label><select name="receiver_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"><option value="">Select recipient</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Subject</label><input type="text" name="subject" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Message *</label><textarea name="body" rows="6" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Attachment</label><input type="file" name="attachment" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('messages.index') }}" class="px-6 py-2 border rounded-xl text-gray-600">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-paper-plane mr-2"></i>Send</button>
            </div>
        </form>
    </div>
</div>
@endsection
