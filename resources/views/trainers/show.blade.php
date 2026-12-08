<x-layout>
    <x-slot:title>パーソナルトレーナー詳細</x-slot:title>

    <div class="flex items-center justify-end gap-2 mb-3">
        <a href="{{ route('trainers.edit', $trainer) }}"
            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded">
            編集する
        </a>

        <form action="{{ route('trainers.destroy', $trainer) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="bg-white border border-red-300 hover:bg-red-50 text-red-600 text-sm font-medium px-4 py-2 rounded">
                削除する
            </button>
        </form>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-sm">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <img src="{{ $trainer->image_url }}" class="w-48 h-48 rounded-full object-cover border">

            <div class="flex-1 w-full">
                <h1 class="text-2xl font-bold mb-4">{{ $trainer->name }}</h1>
                <dl class="divide-y border-y text-sm mb-6">
                    <div class="py-3 flex justify-between">
                        <dt class="font-bold">メインエリア</dt>
                        <dd>{{ $trainer->area }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="font-bold">コース料金</dt>
                        <dd>{{ number_format($trainer->price) }}円（{{ $trainer->duration }}分）</dd>
                    </div>
                </dl>

                {{-- 予約ボタン部分 --}}
                @auth
                    @can('create', [App\Models\Reservation::class, $trainer])
                        <a href="{{ route('trainers.reservations.create', $trainer) }}"
                            class="inline-block text-center w-full md:w-auto bg-orange-500 hover:bg-orange-600 text-white font-bold px-12 py-3 rounded-full">
                            ▶ 予約する
                        </a>
                    @endcan
                @else
                    <a href="{{ route('login') }}"
                        class="inline-block text-center w-full md:w-auto bg-orange-500 hover:bg-orange-600 text-white font-bold px-12 py-3 rounded-full">
                        ログインして予約する
                    </a>
                @endauth
                {{-- 編集・削除ボタン部分 --}}
                <div class="flex items-center gap-3">
                    @can('update', $trainer)
                        <a href="{{ route('trainers.edit', $trainer) }}" ...>
                            編集
                        </a>
                    @endcan

                    @can('delete', $trainer)
                        <form action="{{ route('trainers.destroy', $trainer) }}" method="POST"
                            onsubmit="return confirm('本当に削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" ...>
                                削除
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>

        <div class="mt-8 bg-emerald-50 p-6 rounded-md">
            <h2 class="font-bold border-b border-emerald-200 pb-2 mb-3">メッセージ</h2>
            <p class="text-sm whitespace-pre-line">{{ $trainer->message }}</p>
        </div>


    </div>

    <div class="mt-6 pt-4 border-t flex items-center justify-between">
        <a href="{{ route('trainers.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
            ← 一覧に戻る
        </a>
    </div>

</x-layout>
