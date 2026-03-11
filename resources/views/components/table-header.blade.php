@props(['title', 'createRoute' => null, 'createLabel' => 'Add New'])

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">{{ $title }}</h2>
    @if($createRoute)
    <a href="{{ $createRoute }}" class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition text-sm font-medium">
        <i class="fas fa-plus mr-2"></i> {{ $createLabel }}
    </a>
    @endif
</div>
