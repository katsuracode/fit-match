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
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            {{-- ロゴ --}}
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Fit Match" class="h-12 w-auto object-contain">
            </a>

            {{-- ナビゲーション --}}
            <nav class="flex gap-x-3 items-center space-x-6 text-sm">
                <a href="{{ route('trainers.index') }}"
                    class="{{ request()->routeIs('trainers.index') ? 'text-teal-600 font-bold border-b-2 border-teal-600 py-1' : 'text-gray-600 hover:text-gray-900' }}">
                    トレーナー一覧
                </a>

                @auth
                    <a href="{{ route('reservations.index') }}"
                        class="{{ request()->routeIs('reservations.*') ? 'text-teal-600 font-bold border-b-2 border-teal-600 py-1' : 'text-gray-600 hover:text-gray-900' }}">
                        予約一覧
                    </a>

                    @if (Auth::user()->isTrainer() && Auth::user()->trainer)
                        <a href="{{ route('trainers.show', Auth::user()->trainer) }}"
                            class="{{ request()->routeIs('trainers.show') && request()->route('trainer')?->id === Auth::user()->trainer->id ? 'text-teal-600 font-bold border-b-2 border-teal-600 py-1' : 'text-gray-600 hover:text-gray-900' }}">
                            マイプロフィール
                        </a>
                    @else
                        @can('create', App\Models\Trainer::class)
                            <a href="{{ route('trainers.create') }}"
                                class="{{ request()->routeIs('trainers.create') ? 'text-teal-600 font-bold border-b-2 border-teal-600 py-1' : 'text-gray-600 hover:text-gray-900' }}">
                                トレーナー登録
                            </a>
                        @endcan
                    @endif

                    {{-- ユーザー名＆ロールバッジ --}}
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-full font-medium bg-teal-50 text-teal-700">
                            {{ Auth::user()->role->label() }}
                        </span>
                    </div>

                    {{-- ログアウト --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900 cursor-pointer">
                            ログアウト
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">
                        ログイン
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition">
                        新規登録
                    </a>
                @endauth
            </nav>
        </div>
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
