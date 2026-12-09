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
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            {{-- ロゴ --}}
            <a href="{{ route('trainers.index') }}" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Fit Match" class="h-12 w-auto object-contain">
            </a>

            {{-- ナビゲーション --}}
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('trainers.index') }}" class="text-gray-600 hover:text-gray-900">
                    トレーナー一覧
                </a>

                @auth
                    <a href="{{ route('reservations.index') }}" class="text-gray-600 hover:text-gray-900">
                        予約一覧
                    </a>

                    @if (Auth::user()->isTrainer() && Auth::user()->trainer)
                        <a href="{{ route('trainers.show', Auth::user()->trainer) }}"
                            class="text-gray-600 hover:text-gray-900">
                            マイプロフィール
                        </a>
                    @else
                        @can('create', App\Models\Trainer::class)
                            <a href="{{ route('trainers.create') }}" class="text-gray-600 hover:text-gray-900">
                                トレーナー登録
                            </a>
                        @endcan
                    @endif

                    {{-- ログイン中ユーザー情報とロール表示 --}}
                    <div class="flex items-center gap-2 pl-3 border-l border-gray-200">
                        <span class="font-medium text-gray-800">{{ Auth::user()->name }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 font-medium">
                            {{ Auth::user()->role->label() }}
                        </span>
                    </div>

                    {{-- ログアウトボタン --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-600 underline cursor-pointer">
                            ログアウト
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">
                        ログイン
                    </a>
                    <a href="{{ route('register') }}"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-4 py-2 rounded-full transition">
                        新規登録
                    </a>
                @endauth
            </nav>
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
