@extends('layouts.app')
@section('title', 'Students Report')
@section('page-title', 'Students Report')
@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border"><p class="text-sm text-gray-500">Total Students</p><p class="text-3xl font-bold text-gray-900">{{ $totalStudents }}</p></div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border"><p class="text-sm text-gray-500">Active Students</p><p class="text-3xl font-bold text-green-600">{{ $activeStudents }}</p></div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Gender Distribution</h3>
        <canvas id="genderChart" height="200"></canvas>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Students per Class</h3>
        <canvas id="classChart" height="200"></canvas>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gd = @json($genderDistribution);
    new Chart(document.getElementById('genderChart'), { type: 'pie', data: { labels: Object.keys(gd).map(k => k ? k.charAt(0).toUpperCase() + k.slice(1) : 'Not Set'), datasets: [{ data: Object.values(gd), backgroundColor: ['#3b82f6', '#ec4899', '#94a3b8'] }] } });
    const cd = @json($classDistribution);
    new Chart(document.getElementById('classChart'), { type: 'bar', data: { labels: cd.map(c => c.name), datasets: [{ label: 'Students', data: cd.map(c => c.count), backgroundColor: 'rgba(59, 130, 246, 0.5)', borderRadius: 8 }] }, options: { scales: { y: { beginAtZero: true } } } });
});
</script>
@endpush
@endsection
