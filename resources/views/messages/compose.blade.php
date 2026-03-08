@extends('layouts.app')
@section('title', 'رسالة جديدة')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0"><i class="fas fa-pen"></i> رسالة جديدة</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('messages.send') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3"><label class="form-label">المستلم</label><select name="receiver_id" class="form-select" required><option value="">اختر</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->user_type }})</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">الموضوع</label><input type="text" name="subject" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">الرسالة</label><textarea name="body" class="form-control" rows="6" required></textarea></div>
            <div class="mb-3"><label class="form-label">مرفق</label><input type="file" name="attachment" class="form-control"></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> إرسال</button>
        </form>
    </div>
</div>
@endsection
