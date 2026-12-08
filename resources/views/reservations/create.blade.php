<x-layout>
    <x-slot:title>セッション予約</x-slot:title>

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        <h1 class="text-xl font-bold mb-6">セッション予約</h1>

        {{-- 選択中のトレーナー情報 --}}
        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg mb-6">
            <img src="{{ $trainer->image_url }}" alt="{{ $trainer->name }}"
                class="w-16 h-16 rounded-full object-cover border">
            <div>
                <p class="font-bold">{{ $trainer->name }}</p>
                <p class="text-sm text-gray-600">
                    {{ $trainer->area }} / {{ number_format($trainer->price) }}円（{{ $trainer->duration }}分）
                </p>
            </div>
        </div>

        {{-- 予約済みの時間帯案内 --}}
        @if ($bookedReservations->isNotEmpty())
            <div class="p-4 bg-orange-50 border border-orange-200 rounded-lg mb-6 text-sm">
                <p class="font-bold text-orange-800 mb-2">
                    以下の時間帯は既に予約が入っています（1回 {{ $trainer->duration }}分）
                </p>
                <ul class="space-y-1 text-orange-700">
                    @foreach ($bookedReservations as $booked)
                        <li>
                            ・{{ $booked->reserved_at->format('Y/m/d H:i') }} 〜 {{ $booked->end_at->format('H:i') }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('trainers.reservations.store', $trainer) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">希望日時</label>
                <div class="grid grid-cols-2 gap-3">
                    {{-- 日付 --}}
                    <input type="date" name="date" min="{{ now()->format('Y-m-d') }}"
                        value="{{ old('date') }}" class="w-full border rounded px-3 py-2">

                    {{-- 時間（9:00〜21:00の15分刻み） --}}
                    <select name="time" class="w-full border rounded px-3 py-2">
                        <option value="">時間を選択</option>
                        @for ($hour = 9; $hour <= 21; $hour++)
                            @foreach (['00', '15', '30', '45'] as $minute)
                                @php $time = sprintf('%02d:%s', $hour, $minute); @endphp
                                <option value="{{ $time }}" @selected(old('time') === $time)>
                                    {{ $time }}
                                </option>
                            @endforeach
                        @endfor
                    </select>
                </div>
                @error('date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @error('time')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @error('reserved_at')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">お名前</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                    placeholder="例：山田 太郎" class="w-full border rounded px-3 py-2">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">メールアドレス</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                    placeholder="example@example.com" class="w-full border rounded px-3 py-2">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">ご要望・連絡事項（任意）</label>
                <textarea name="note" rows="4" placeholder="トレーニングの目的や気になる部位などがあればご記入ください"
                    class="w-full border rounded px-3 py-2">{{ old('note') }}</textarea>
                @error('note')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center gap-4">
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-2.5 rounded-full">
                    予約を確定する
                </button>
                <a href="{{ route('trainers.show', $trainer) }}" class="text-sm text-gray-500 hover:text-gray-700">
                    戻る
                </a>
            </div>
        </form>
    </div>
</x-layout>
