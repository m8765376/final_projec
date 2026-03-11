@extends('layouts.app')
@section('title', 'School Dashboard')
@section('page-title', $school->name ?? 'School Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Students</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($total_students) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-graduate text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Teachers</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($total_teachers) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chalkboard-teacher text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Classes</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $total_classes }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-door-open text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Branches</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $total_branches }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-code-branch text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Financial Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white">
        <p class="text-green-100 text-sm">Total Collected</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($total_payments, 0) }} SAR</p>
    </div>
    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-6 text-white">
        <p class="text-red-100 text-sm">Pending Payments</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($pending_payments, 0) }} SAR</p>
    </div>
</div>

<!-- Charts and AI -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Attendance Chart -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Weekly Attendance Rate</h3>
        <canvas id="attendanceChart" height="200"></canvas>
    </div>

    <!-- AI Insights -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-brain text-purple-500 mr-2"></i>AI Insights
            </h3>
            <a href="{{ route('ai.index') }}" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <div class="space-y-3 max-h-64 overflow-y-auto">
            @forelse($ai_insights as $insight)
            <div class="p-3 rounded-xl border {{ $insight->priority === 'high' ? 'border-red-200 bg-red-50' : ($insight->priority === 'medium' ? 'border-yellow-200 bg-yellow-50' : 'border-gray-200 bg-gray-50') }}">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-medium text-sm text-gray-800">{{ $insight->title }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($insight->content, 100) }}</p>
                    </div>
                    <span class="px-2 py-0.5 text-xs rounded-full {{ $insight->priority === 'high' ? 'bg-red-100 text-red-700' : ($insight->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700') }}">
                        {{ ucfirst($insight->priority) }}
                    </span>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No insights available. Run AI analysis to generate insights.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <a href="{{ route('students.create') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition">
            <i class="fas fa-user-plus text-blue-600 text-xl mb-2"></i>
            <span class="text-xs text-gray-700 font-medium">Add Student</span>
        </a>
        <a href="{{ route('teachers.create') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition">
            <i class="fas fa-user-tie text-green-600 text-xl mb-2"></i>
            <span class="text-xs text-gray-700 font-medium">Add Teacher</span>
        </a>
        <a href="{{ route('attendance.index') }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition">
            <i class="fas fa-clipboard-check text-purple-600 text-xl mb-2"></i>
            <span class="text-xs text-gray-700 font-medium">Attendance</span>
        </a>
        <a href="{{ route('grades.create') }}" class="flex flex-col items-center p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition">
            <i class="fas fa-chart-bar text-orange-600 text-xl mb-2"></i>
            <span class="text-xs text-gray-700 font-medium">Add Grades</span>
        </a>
        <a href="{{ route('payments.create') }}" class="flex flex-col items-center p-4 bg-red-50 rounded-xl hover:bg-red-100 transition">
            <i class="fas fa-credit-card text-red-600 text-xl mb-2"></i>
            <span class="text-xs text-gray-700 font-medium">New Payment</span>
        </a>
        <a href="{{ route('reports.index') }}" class="flex flex-col items-center p-4 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition">
            <i class="fas fa-chart-pie text-indigo-600 text-xl mb-2"></i>
            <span class="text-xs text-gray-700 font-medium">Reports</span>
        </a>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const attendanceData = @json($attendance_chart);
    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels: attendanceData.map(d => d.date),
            datasets: [{
                label: 'Attendance Rate (%)',
                data: attendanceData.map(d => d.rate),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, max: 100 } }
        }
    });
});
</script>
@endpush
@endsection
