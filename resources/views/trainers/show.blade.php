<x-layout>
    <x-slot:title>パーソナルトレーナー詳細</x-slot:title>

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

                <button type="button"
                    class="w-full md:w-auto bg-orange-500 text-white font-bold px-12 py-3 rounded-full">
                    ▶ 予約する
                </button>
            </div>
        </div>

        <div class="mt-8 bg-emerald-50 p-6 rounded-md">
            <h2 class="font-bold border-b border-emerald-200 pb-2 mb-3">メッセージ</h2>
            <p class="text-sm whitespace-pre-line">{{ $trainer->message }}</p>
        </div>
    </div>
</x-layout>
