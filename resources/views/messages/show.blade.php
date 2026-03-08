@extends('layouts.app')
@section('title', $message->subject)

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">{{ $message->subject }}</h5>
        <small class="text-muted">{{ $message->created_at->format('Y/m/d H:i') }}</small>
    </div>
    <div class="card-body">
        <div class="d-flex gap-3 mb-3 text-muted">
            <span><strong>من:</strong> {{ $message->sender->name ?? '-' }}</span>
            <span><strong>إلى:</strong> {{ $message->receiver->name ?? '-' }}</span>
        </div>
        <div class="border rounded p-3 bg-light">{!! nl2br(e($message->body)) !!}</div>
        @if($message->attachment)<div class="mt-2"><a href="{{ Storage::url($message->attachment) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> تحميل المرفق</a></div>@endif
    </div>
</div>

<!-- Replies -->
@foreach($message->replies as $reply)
<div class="card mb-3 ms-4">
    <div class="card-body">
        <div class="d-flex justify-content-between"><strong>{{ $reply->sender->name }}</strong><small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small></div>
        <p class="mt-2 mb-0">{!! nl2br(e($reply->body)) !!}</p>
    </div>
</div>
@endforeach

<!-- Reply form -->
<div class="card ms-4">
    <div class="card-body">
        <form method="POST" action="{{ route('messages.reply', $message) }}">
            @csrf
            <div class="mb-3"><textarea name="body" class="form-control" rows="3" placeholder="اكتب ردك هنا..." required></textarea></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-reply"></i> رد</button>
        </form>
    </div>
</div>
@endsection
