<x-layout>
    <x-slot:title>トレーナー一覧</x-slot:title>

    <h1 class="text-xl font-bold mb-6">トレーナー一覧</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($trainers as $trainer)
            <x-trainer-card :trainer="$trainer" />
        @endforeach
    </div>

    <div class="mt-8">
        {{ $trainers->links() }}
    </div>
</x-layout>
