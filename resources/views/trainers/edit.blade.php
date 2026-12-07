<x-layout>
    <x-slot:title>トレーナー編集</x-slot:title>

    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-sm">
        <h1 class="text-xl font-bold mb-6">トレーナー情報の編集</h1>

        <form action="{{ route('trainers.update', $trainer) }}" method="POST" enctype="multipart/form-data"
            class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">トレーナー名</label>
                <input type="text" name="name" value="{{ old('name', $trainer->name) }}"
                    class="w-full border rounded px-3 py-2">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">プロフィール画像</label>
                <div class="mb-2">
                    <img src="{{ $trainer->image_url }}" alt="{{ $trainer->name }}"
                        class="w-24 h-24 object-cover rounded">
                </div>
                <input type="file" name="profile_image" accept="image/*" class="w-full text-sm">
                <p class="text-xs text-gray-500 mt-1">※変更する場合のみ選択してください</p>
                @error('profile_image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">活動エリア</label>
                <input type="text" name="area" value="{{ old('area', $trainer->area) }}"
                    class="w-full border rounded px-3 py-2">
                @error('area')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">コース料金（円）</label>
                <input type="number" name="price" value="{{ old('price', $trainer->price) }}"
                    class="w-full border rounded px-3 py-2">
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">セッション時間</label>
                <select name="duration" class="w-full border rounded px-3 py-2">
                    @foreach (\App\Models\Trainer::DURATIONS as $minutes)
                        <option value="{{ $minutes }}" @selected(old('duration', $trainer->duration) == $minutes)>
                            {{ $minutes }}分
                        </option>
                    @endforeach
                </select>
                @error('duration')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">メッセージ・自己紹介</label>
                <textarea name="message" rows="5" class="w-full border rounded px-3 py-2">{{ old('message', $trainer->message) }}</textarea>
                @error('message')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex items-center gap-4">
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium px-6 py-2 rounded">
                    更新する
                </button>
                <a href="{{ route('trainers.show', $trainer) }}" class="text-sm text-gray-500 hover:text-gray-700">
                    キャンセル
                </a>
            </div>
        </form>
    </div>
</x-layout>
