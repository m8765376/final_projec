@extends('layouts.app')
@section('title', 'Message')
@section('page-title', 'Message')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center"><span class="text-blue-600 font-medium">{{ substr($message->sender->name ?? 'U', 0, 1) }}</span></div>
                <div><p class="font-medium text-gray-800">{{ $message->sender->name ?? 'Unknown' }}</p><p class="text-xs text-gray-500">{{ $message->created_at->format('M d, Y H:i') }}</p></div>
            </div>
            <span class="text-xs text-gray-400">To: {{ $message->receiver->name ?? 'Unknown' }}</span>
        </div>
        @if($message->subject)<h3 class="font-semibold text-gray-800 mb-3">{{ $message->subject }}</h3>@endif
        <div class="text-gray-600 whitespace-pre-wrap">{{ $message->body }}</div>
        @if($message->attachment)<div class="mt-4"><a href="{{ asset('storage/' . $message->attachment) }}" class="text-blue-600 text-sm hover:underline"><i class="fas fa-paperclip mr-1"></i>Download Attachment</a></div>@endif
    </div>
    <div class="mt-4"><a href="{{ route('messages.index') }}" class="text-blue-600 hover:underline text-sm"><i class="fas fa-arrow-left mr-1"></i>Back to Messages</a></div>
</div>
@endsection
