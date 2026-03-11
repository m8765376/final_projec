@extends('layouts.app')
@section('title', 'Grades Report')
@section('page-title', 'Grades Report')
@section('content')
<div class="bg-white rounded-2xl p-4 shadow-sm border mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="class_id" class="px-4 py-2 border border-gray-200 rounded-xl text-sm"><option value="">Select Class</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl text-sm font-medium">Generate</button>
    </form>
</div>
@if(!empty($chartData) && isset($chartData['distribution']))
<div class="bg-white rounded-2xl shadow-sm border p-6">
    <h3 class="font-semibold text-gray-800 mb-4">Grade Distribution</h3>
    <canvas id="gradeChart" height="120"></canvas>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dist = @json($chartData['distribution']);
    new Chart(document.getElementById('gradeChart'), {
        type: 'doughnut',
        data: { labels: ['Excellent (90+)', 'Good (75-89)', 'Average (60-74)', 'Below Average (<60)'], datasets: [{ data: [dist.excellent, dist.good, dist.average, dist.below_average], backgroundColor: ['#22c55e', '#3b82f6', '#eab308', '#ef4444'] }] },
        options: { responsive: true }
    });
});
</script>
@endpush
@endif
@endsection
