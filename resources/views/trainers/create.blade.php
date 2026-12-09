<x-layout>
    <x-slot:title>パーソナルトレーナー登録</x-slot:title>
    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-sm">
        <h1 class="text-xl font-bold mb-6">トレーナー登録</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-600 rounded text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('trainers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">名前</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2"
                    required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">プロフィール画像</label>
                <input type="file" name="profile_image" accept="image/*" class="text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">メインエリア</label>
                <input type="text" name="area" value="{{ old('area') }}" placeholder="例: 横浜市"
                    class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">コース料金（円）</label>
                <input type="number" name="price" value="{{ old('price') }}" placeholder="14300"
                    class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">セッション時間</label>
                <select name="duration" class="w-full border rounded px-3 py-2">
                    @foreach (\App\Models\Trainer::DURATIONS as $minutes)
                        <option value="{{ $minutes }}" @selected(old('duration', 60) == $minutes)>
                            {{ $minutes }}分
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">メッセージ</label>
                <textarea name="message" rows="4" class="w-full border rounded px-3 py-2" required>{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="w-full bg-orange-500 text-white font-bold py-2.5 rounded hover:bg-orange-600">
                登録する
            </button>
        </form>
    </div>
</x-layout>
