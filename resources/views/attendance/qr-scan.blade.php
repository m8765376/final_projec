@extends('layouts.app')
@section('title', 'QR Attendance')
@section('page-title', 'QR Code Attendance')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
        <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-qrcode text-purple-600 text-3xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Scan QR Code</h3>
        <p class="text-sm text-gray-500 mb-6">Enter or scan the student QR code to record attendance</p>

        <form method="POST" action="{{ route('attendance.qr-process') }}">
            @csrf
            <div class="mb-4">
                <input type="text" name="qr_code" placeholder="Enter QR Code" required autofocus
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-center text-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <button type="submit" class="w-full px-6 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 font-medium">
                <i class="fas fa-check mr-2"></i> Record Attendance
            </button>
        </form>
    </div>
</div>
@endsection
