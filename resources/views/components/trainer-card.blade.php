@props(['trainer'])

<a href="{{ route('trainers.show', $trainer) }}"
    class="bg-white p-5 rounded-lg shadow-sm hover:shadow flex items-center space-x-4">
    <img src="{{ $trainer->image_url }}" alt="{{ $trainer->name }}" class="w-20 h-20 rounded-full object-cover border">
    <div>
        <h2 class="font-bold text-lg">{{ $trainer->name }}</h2>
        <p class="text-sm text-gray-500">{{ $trainer->area }}</p>
        <p class="text-orange-600 font-bold mt-1">
            {{ number_format($trainer->price) }}円
            <span class="text-xs text-gray-500 font-normal">/ {{ $trainer->duration }}分</span>
        </p>
    </div>
</a>
