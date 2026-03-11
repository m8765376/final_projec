@extends('layouts.app')
@section('title', 'Attendance Report')
@section('page-title', 'Attendance Report')
@section('content')
<div class="bg-white rounded-2xl p-4 shadow-sm border mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="class_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
        <input type="date" name="start_date" value="{{ $startDate }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm">
        <input type="date" name="end_date" value="{{ $endDate }}" class="px-4 py-2 border border-gray-200 rounded-xl text-sm">
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl text-sm font-medium">Generate</button>
    </form>
</div>

@if($stats)
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border text-center"><p class="text-gray-500 text-xs">Total</p><p class="text-2xl font-bold">{{ $stats['total'] }}</p></div>
    <div class="bg-green-50 rounded-xl p-4 text-center"><p class="text-green-600 text-xs">Present</p><p class="text-2xl font-bold text-green-700">{{ $stats['present'] }}</p></div>
    <div class="bg-red-50 rounded-xl p-4 text-center"><p class="text-red-600 text-xs">Absent</p><p class="text-2xl font-bold text-red-700">{{ $stats['absent'] }}</p></div>
    <div class="bg-yellow-50 rounded-xl p-4 text-center"><p class="text-yellow-600 text-xs">Late</p><p class="text-2xl font-bold text-yellow-700">{{ $stats['late'] }}</p></div>
    <div class="bg-blue-50 rounded-xl p-4 text-center"><p class="text-blue-600 text-xs">Rate</p><p class="text-2xl font-bold text-blue-700">{{ $stats['attendance_rate'] }}%</p></div>
</div>

@if(count($chartData) > 0)
<div class="bg-white rounded-2xl shadow-sm border p-6">
    <h3 class="font-semibold text-gray-800 mb-4">Daily Attendance Rate</h3>
    <canvas id="attendanceChart" height="120"></canvas>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const data = @json($chartData);
    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: { labels: data.map(d => d.date), datasets: [{ label: 'Attendance Rate (%)', data: data.map(d => d.rate), borderColor: 'rgb(34, 197, 94)', backgroundColor: 'rgba(34, 197, 94, 0.1)', fill: true, tension: 0.4 }] },
        options: { responsive: true, scales: { y: { beginAtZero: true, max: 100 } } }
    });
});
</script>
@endpush
@endif
@endif
@endsection
