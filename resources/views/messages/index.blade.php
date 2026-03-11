@extends('layouts.app')
@section('title', 'Messages')
@section('page-title', 'Messages')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex space-x-4">
        <a href="{{ route('messages.index', ['type' => 'inbox']) }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ ($type ?? 'inbox') === 'inbox' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">Inbox @if($unreadCount > 0)<span class="ml-1 px-1.5 py-0.5 bg-red-500 text-white text-xs rounded-full">{{ $unreadCount }}</span>@endif</a>
        <a href="{{ route('messages.index', ['type' => 'sent']) }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ ($type ?? 'inbox') === 'sent' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600' }}">Sent</a>
    </div>
    <a href="{{ route('messages.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 text-sm font-medium"><i class="fas fa-pen mr-2"></i>Compose</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <div class="divide-y divide-gray-100">
        @forelse($messages as $message)
        <a href="{{ route('messages.show', $message) }}" class="block p-4 hover:bg-gray-50 {{ !$message->is_read && $type !== 'sent' ? 'bg-blue-50' : '' }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center"><span class="text-blue-600 text-sm font-medium">{{ substr($type === 'sent' ? ($message->receiver->name ?? 'U') : ($message->sender->name ?? 'U'), 0, 1) }}</span></div>
                    <div>
                        <p class="font-medium text-gray-800 text-sm {{ !$message->is_read && $type !== 'sent' ? 'font-bold' : '' }}">{{ $type === 'sent' ? ($message->receiver->name ?? 'Unknown') : ($message->sender->name ?? 'Unknown') }}</p>
                        <p class="text-xs text-gray-500">{{ $message->subject ?? 'No Subject' }}</p>
                    </div>
                </div>
                <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
            </div>
        </a>
        @empty
        <div class="p-8 text-center text-gray-500">No messages.</div>
        @endforelse
    </div>
    @if($messages->hasPages())<div class="px-6 py-4 border-t">{{ $messages->links() }}</div>@endif
</div>
@endsection
