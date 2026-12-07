@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-6">トレーナー一覧</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($trainers as $trainer)
            <a href="{{ route('trainers.show', $trainer) }}"
                class="bg-white p-5 rounded-lg shadow-sm hover:shadow flex items-center space-x-4">
                <img src="{{ $trainer->image_url }}" class="w-20 h-20 rounded-full object-cover border">
                <div>
                    <h2 class="font-bold text-lg">{{ $trainer->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $trainer->area }}</p>
                    <p class="text-orange-600 font-bold mt-1">{{ number_format($trainer->price) }}円</p>
                </div>
            </a>
        @endforeach
    </div>
@endsection
