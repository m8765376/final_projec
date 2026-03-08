@extends('layouts.app')
@section('title', 'الرسائل المرسلة')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-paper-plane"></i> المرسلة</h4>
    <div><a href="{{ route('messages.compose') }}" class="btn btn-primary"><i class="fas fa-pen"></i> رسالة جديدة</a><a href="{{ route('messages.inbox') }}" class="btn btn-outline-secondary ms-2"><i class="fas fa-inbox"></i> الوارد</a></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($messages as $msg)
            <a href="{{ route('messages.show', $msg) }}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between">
                    <div><strong>إلى: {{ $msg->receiver->name ?? '-' }}</strong><span class="text-muted ms-2">{{ $msg->subject }}</span></div>
                    <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
                </div>
            </a>
            @empty
            <div class="text-center py-5 text-muted">لا توجد رسائل مرسلة</div>
            @endforelse
        </div>
    </div>
    @if($messages->hasPages())<div class="card-footer">{{ $messages->links() }}</div>@endif
</div>
@endsection
