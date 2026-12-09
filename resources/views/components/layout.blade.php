@props(['fullWidth' => false])

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Fit Match' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <header class="bg-white shadow-sm {{ $fullWidth ? '' : 'mb-8' }} sticky top-0 z-30">
        {{-- 既存の <header> 中身はそのまま --}}
    </header>

    <main class="{{ $fullWidth ? 'flex-1' : 'max-w-6xl w-full mx-auto px-4 pb-12 flex-1' }}">
        {{-- フラッシュメッセージ等があればここに表示 --}}
        @if (session('success'))
            <div class="{{ $fullWidth ? 'max-w-6xl mx-auto px-4 mt-4' : 'mb-6' }}">
                <div class="p-4 bg-teal-50 border border-teal-200 text-teal-800 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="bg-gray-900 text-gray-400 text-sm py-8 mt-auto">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-white font-bold text-base tracking-tight">Fit Match</span>
                <span class="text-gray-600">|</span>
                <span>パーソナルトレーナーマッチングプラットフォーム</span>
            </div>
            <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Fit Match. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>
