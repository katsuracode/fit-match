<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'トレーナー予約' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <header class="bg-white shadow-sm mb-8">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('trainers.index') }}" class="text-xl font-bold text-orange-500"><img src="/logo.png"
                    alt="Fit Match" class="h-24 w-24"></a>
            <div class="space-x-4">
                <a href="{{ route('trainers.index') }}" class="text-sm text-gray-600">一覧</a>
                <a href="{{ route('trainers.create') }}"
                    class="bg-orange-500 text-white text-sm px-4 py-2 rounded">トレーナー登録</a>
                <a href="{{ route('reservations.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    予約一覧
                </a>
            </div>
        </div>
    </header>
    <main class="max-w-4xl mx-auto px-4 pb-16">
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif
        {{ $slot }}
    </main>
</body>

</html>
