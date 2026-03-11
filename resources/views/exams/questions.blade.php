@extends('layouts.app')
@section('title', 'Manage Questions')
@section('page-title', 'Questions - ' . $exam->title)
@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Add Question</h3>
        <form method="POST" action="{{ route('exams.questions.store', $exam) }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                    <select name="type" required class="w-full px-4 py-2 border border-gray-200 rounded-xl" x-data="{ type: 'multiple_choice' }" x-model="type">
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="true_false">True/False</option>
                        <option value="short_answer">Short Answer</option>
                        <option value="essay">Essay</option>
                    </select>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Question *</label><textarea name="question" rows="3" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Options (one per line, for MCQ)</label>
                    <textarea name="options[]" rows="4" class="w-full px-4 py-2 border border-gray-200 rounded-xl" placeholder="Option A&#10;Option B&#10;Option C&#10;Option D"></textarea></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Correct Answer</label><input type="text" name="correct_answer" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Marks *</label><input type="number" name="marks" value="1" step="0.5" required class="w-full px-4 py-2 border border-gray-200 rounded-xl"></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Explanation</label><textarea name="explanation" rows="2" class="w-full px-4 py-2 border border-gray-200 rounded-xl"></textarea></div>
            </div>
            <div class="mt-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium"><i class="fas fa-plus mr-2"></i>Add Question</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Questions ({{ $exam->questions->count() }})</h3>
        <div class="space-y-3">
            @forelse($exam->questions as $i => $q)
            <div class="border rounded-xl p-4">
                <div class="flex justify-between"><span class="font-medium text-gray-800">Q{{ $i + 1 }}. {{ $q->question }}</span><span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">{{ $q->marks }} marks</span></div>
                <p class="text-xs text-gray-500 mt-1">Type: {{ ucfirst(str_replace('_', ' ', $q->type)) }} | Answer: {{ $q->correct_answer ?? 'Manual grading' }}</p>
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4">No questions added yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
