<x-layout>
    <x-slot:title>トレーナー一覧</x-slot:title>

    <h1 class="text-xl font-bold mb-6">トレーナー一覧</h1>

    {{-- キーワード・エリア検索フォーム --}}
    <form action="{{ route('trainers.index') }}" method="GET" class="mb-6 flex flex-col sm:flex-row gap-2">
        <input type="text" name="area" value="{{ request('area') }}" placeholder="エリア（例：渋谷区、横浜市）"
            class="sm:w-56 bg-white border rounded px-3 py-2 text-sm">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="トレーナー名・キーワードで検索"
            class="flex-1 bg-white border rounded px-3 py-2 text-sm">
        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium px-5 py-2 rounded">
            検索
        </button>
        @if (request()->filled('keyword') || request()->filled('area'))
            <a href="{{ route('trainers.index') }}"
                class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2 flex items-center">
                クリア
            </a>
        @endif
    </form>

    {{-- 一覧表示 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($trainers as $trainer)
            <x-trainer-card :trainer="$trainer" />
        @empty
            <div class="col-span-full bg-white p-8 rounded-lg shadow-sm text-center text-gray-500">
                一致するトレーナーが見つかりませんでした。
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $trainers->links() }}
    </div>
</x-layout>
