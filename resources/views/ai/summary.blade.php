@extends('layouts.app')
@section('title', 'ملخص الدرس')

@section('content')
<h4 class="mb-4"><i class="fas fa-file-alt"></i> ملخص الدرس</h4>
<div class="card"><div class="card-body"><div class="border rounded p-4 bg-light" style="white-space:pre-wrap;line-height:1.8">{!! nl2br(e($summary)) !!}</div></div></div>
<div class="mt-3"><a href="{{ route('ai.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> رجوع</a></div>
@endsection
