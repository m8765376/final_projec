@extends('layouts.app')
@section('title', 'AI Assistant')
@section('page-title', 'AI Assistant')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-8 text-white mb-6">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center"><i class="fas fa-robot text-3xl"></i></div>
            <div><h2 class="text-2xl font-bold">AI Assistant</h2><p class="text-purple-200">Intelligent analysis and recommendations for your school</p></div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h3 class="font-semibold text-gray-800 mb-3"><i class="fas fa-user-graduate text-blue-500 mr-2"></i>Analyze Student</h3>
            <p class="text-sm text-gray-500 mb-4">Get AI-powered insights about a student's performance, attendance, and recommendations.</p>
            <form method="GET" action="{{ route('students.index') }}">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 text-sm font-medium">Select Student to Analyze</button>
            </form>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h3 class="font-semibold text-gray-800 mb-3"><i class="fas fa-door-open text-green-500 mr-2"></i>Analyze Class</h3>
            <p class="text-sm text-gray-500 mb-4">Get class-wide performance analysis, identify at-risk students and improvement areas.</p>
            <form method="GET" action="{{ route('classes.index') }}">
                <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 text-sm font-medium">Select Class to Analyze</button>
            </form>
        </div>
    </div>

    <!-- Recent Insights -->
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Recent Insights</h3>
        <div class="space-y-3">
            @forelse($insights as $insight)
            <div class="flex items-start space-x-3 p-3 {{ $insight->priority === 'high' ? 'bg-red-50' : 'bg-gray-50' }} rounded-xl">
                <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $insight->priority === 'high' ? 'bg-red-100' : 'bg-purple-100' }}">
                    <i class="fas fa-lightbulb {{ $insight->priority === 'high' ? 'text-red-600' : 'text-purple-600' }} text-sm"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800 text-sm">{{ $insight->title }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($insight->content, 120) }}</p>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No insights yet. Analyze a student or class to generate insights.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
