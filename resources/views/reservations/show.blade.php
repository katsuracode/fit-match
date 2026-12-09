<x-layout>
    <x-slot:title>予約詳細</x-slot:title>

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        <h1 class="text-xl font-bold mb-6">ご予約内容の確認</h1>

        <dl class="divide-y border-y text-sm mb-6">
            <div class="py-3 flex items-center justify-between">
                <dt class="font-bold text-gray-600">ステータス</dt>
                <span class="text-xs px-2 py-2 rounded-full font-medium {{ $reservation->status->badgeClass() }}">
                    {{ $reservation->status->label() }}
                </span>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="font-bold text-gray-600">予約番号</dt>
                <dd>#{{ $reservation->id }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="font-bold text-gray-600">担当トレーナー</dt>
                <dd>
                    <a href="{{ route('trainers.show', $reservation->trainer) }}"
                        class="text-orange-600 hover:underline">
                        {{ $reservation->trainer->name }}
                    </a>
                </dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="font-bold text-gray-600">予約日時</dt>
                <dd>
                    {{ $reservation->reserved_at->format('Y年m月d日 H:i') }}
                    〜 {{ $reservation->end_at->format('H:i') }}
                    （{{ $reservation->trainer->duration }}分）
                </dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="font-bold text-gray-600">料金</dt>
                <dd>{{ number_format($reservation->trainer->price) }}円</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="font-bold text-gray-600">お名前</dt>
                <dd>{{ $reservation->name }}</dd>
            </div>
            <div class="py-3 flex justify-between">
                <dt class="font-bold text-gray-600">メールアドレス</dt>
                <dd>{{ $reservation->email }}</dd>
            </div>
            @if ($reservation->note)
                <div class="py-3">
                    <dt class="font-bold text-gray-600 mb-1">ご要望・連絡事項</dt>
                    <dd class="whitespace-pre-line text-gray-700">{{ $reservation->note }}</dd>
                </div>
            @endif

        </dl>

        <div class="mt-6 flex items-center justify-between">
            <a href="{{ route('reservations.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                予約一覧へ戻る
            </a>

            @can('cancel', $reservation)
                <form action="{{ route('reservations.cancel', $reservation) }}" method="POST"
                    onsubmit="return confirm('この予約をキャンセルしてもよろしいですか？');">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="text-sm bg-red-500 hover:bg-red-600 text-white font-bold px-5 py-2 rounded-full transition cursor-pointer">
                        予約をキャンセルする
                    </button>
                </form>
            @endcan
        </div>
    </div>
</x-layout>
