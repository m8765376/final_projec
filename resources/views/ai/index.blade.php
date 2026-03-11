@extends('layouts.app')
@section('title', 'AI Insights')
@section('page-title', 'AI Insights')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800"><i class="fas fa-brain text-purple-500 mr-2"></i>AI Insights</h2>
    <a href="{{ route('ai.assistant') }}" class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 text-sm font-medium"><i class="fas fa-robot mr-2"></i>AI Assistant</a>
</div>

<div class="space-y-4">
    @forelse($insights as $insight)
    <div class="bg-white rounded-2xl shadow-sm border p-6 {{ !$insight->is_read ? 'border-l-4 border-l-purple-500' : '' }}">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center space-x-2 mb-2">
                    <span class="px-2 py-0.5 text-xs rounded-full {{ $insight->priority === 'high' ? 'bg-red-100 text-red-700' : ($insight->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700') }}">{{ ucfirst($insight->priority) }}</span>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-purple-100 text-purple-700">{{ ucfirst(str_replace('_', ' ', $insight->type)) }}</span>
                    @if($insight->student)<span class="text-xs text-gray-500">Student: {{ $insight->student->user->name ?? 'N/A' }}</span>@endif
                </div>
                <h3 class="font-semibold text-gray-800">{{ $insight->title }}</h3>
                <p class="text-sm text-gray-600 mt-1">{{ $insight->content }}</p>
                <p class="text-xs text-gray-400 mt-2">{{ $insight->created_at->diffForHumans() }}</p>
            </div>
            @if(!$insight->is_read)
            <form method="POST" action="{{ route('ai.mark-read', $insight) }}">@csrf<button class="text-xs text-gray-400 hover:text-gray-600"><i class="fas fa-check"></i></button></form>
            @endif
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl shadow-sm border p-8 text-center"><i class="fas fa-brain text-6xl text-gray-200 mb-4"></i><p class="text-gray-500">No insights available. Run AI analysis on students or classes.</p></div>
    @endforelse
</div>
@if($insights->hasPages())<div class="mt-6">{{ $insights->links() }}</div>@endif
@endsection
