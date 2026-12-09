<x-layout :full-width="true">
    <x-slot:title>Fit Match | あなたにぴったりのパーソナルトレーナーを見つけよう</x-slot:title>

    {{-- 1. ヒーローセクション --}}
    <section class="relative bg-gray-950 text-white overflow-hidden">
        {{-- 背景画像とグラデーションオーバーレイ --}}
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.jpg') }}" alt="パーソナルトレーニング"
                class="w-full h-full object-cover object-center opacity-75">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-950/95 via-gray-900/75 to-gray-900/20"></div>
        </div>

        <div class="relative max-w-6xl mx-auto px-4 py-20 sm:py-28 lg:py-32">
            <div class="max-w-2xl">
                <span
                    class="inline-block px-3 py-1 mb-5 text-xs font-semibold tracking-wider uppercase bg-teal-500/20 text-teal-300 border border-teal-400/30 rounded-full">
                    Personal Training Matching
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight mb-6">
                    本気で変わるなら、<br>
                    <span class="text-teal-400">最高のパートナー</span>と。
                </h1>

                <p class="text-gray-300 text-base sm:text-lg leading-relaxed mb-8">
                    ダイエット、ボディメイク、競技パフォーマンス向上まで。<br class="hidden sm:inline">
                    実績豊富なパーソナルトレーナーを比較し、空き時間からそのままオンライン予約できます。
                </p>

                {{-- CTAボタン --}}
                <div class="flex flex-wrap items-center gap-4 mb-12">
                    <a href="{{ route('trainers.index') }}"
                        class="px-7 py-3.5 bg-teal-600 hover:bg-teal-500 text-white font-bold rounded-lg shadow-lg shadow-teal-900/40 transition">
                        トレーナーを探す
                    </a>

                    @guest
                        <a href="{{ route('register') }}"
                            class="px-7 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold border border-white/25 rounded-lg backdrop-blur-sm transition">
                            無料会員登録
                        </a>
                    @else
                        <a href="{{ route('reservations.index') }}"
                            class="px-7 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold border border-white/25 rounded-lg backdrop-blur-sm transition">
                            予約一覧を確認する
                        </a>
                    @endguest
                </div>

                {{-- クイック検索バー --}}
                <form action="{{ route('trainers.index') }}" method="GET"
                    class="bg-white/95 backdrop-blur-md p-3 rounded-xl shadow-xl grid grid-cols-1 sm:grid-cols-12 gap-2 text-gray-800">
                    <div class="sm:col-span-5">
                        <input type="text" name="area" placeholder="エリア（例：渋谷区、横浜市）"
                            class="w-full border-0 bg-gray-100 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div class="sm:col-span-5">
                        <input type="text" name="keyword" placeholder="目的・キーワード（例：ダイエット）"
                            class="w-full border-0 bg-gray-100 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit"
                            class="w-full h-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-lg transition cursor-pointer">
                            検索
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- 2. Fit Match が選ばれる理由 --}}
    <section class="py-16 sm:py-20 bg-white border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <p class="text-xs font-bold tracking-widest text-teal-600 uppercase mb-2">Why Fit Match</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">シンプルで確実なマッチング体験</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-7 rounded-2xl bg-gray-50 border border-gray-100">
                    <div
                        class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg mb-5">
                        01
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">エリア・予算で比較検索</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        活動エリア、1回あたりの料金、得意分野から自分のライフスタイルに合ったトレーナーをすぐに見つけられます。
                    </p>
                </div>

                <div class="p-7 rounded-2xl bg-gray-50 border border-gray-100">
                    <div
                        class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg mb-5">
                        02
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">空き枠を見てそのまま予約</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        トレーナーごとの予約済み時間帯をリアルタイムに反映。煩わしい日程調整のメッセージなしで即時予約が可能です。
                    </p>
                </div>

                <div class="p-7 rounded-2xl bg-gray-50 border border-gray-100">
                    <div
                        class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-lg mb-5">
                        03
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">マイページで予定を一元管理</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        確定したセッションの日時確認から急な予定変更時のキャンセル手続きまで、画面上でスムーズに完結します。
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. 注目のトレーナー --}}
    @if ($featuredTrainers->isNotEmpty())
        <section class="py-16 sm:py-20 bg-gray-50">
            <div class="max-w-6xl mx-auto px-4">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-teal-600 uppercase mb-2">Trainers</p>
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">登録トレーナー紹介</h2>
                    </div>
                    <a href="{{ route('trainers.index') }}"
                        class="text-sm font-semibold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                        すべてのトレーナーを見る
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($featuredTrainers as $trainer)
                        <div
                            class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition">
                            <div class="aspect-[4/3] bg-gray-200 overflow-hidden">
                                <img src="{{ $trainer->image_url }}" alt="{{ $trainer->name }}"
                                    class="w-full h-full object-cover">
                            </div>

                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-bold text-lg text-gray-900">{{ $trainer->name }}</h3>
                                        <span class="text-xs px-2 py-0.5 rounded bg-teal-50 text-teal-700 font-medium">
                                            {{ $trainer->area }}
                                        </span>
                                    </div>
                                    <span class="text-sm font-bold text-gray-800">
                                        {{ number_format($trainer->price) }}円<span
                                            class="text-xs font-normal text-gray-500"> /
                                            {{ $trainer->duration }}分</span>
                                    </span>
                                </div>

                                <p class="text-sm text-gray-600 line-clamp-3 mb-5 flex-1">
                                    {{ $trainer->message }}
                                </p>

                                <a href="{{ route('trainers.show', $trainer) }}"
                                    class="block w-full text-center py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition">
                                    詳細・予約する
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. ご利用の流れ & トレーナー募集CTA --}}
    <section class="py-16 sm:py-20 bg-white border-t border-gray-100">
        <div class="max-w-6xl mx-auto px-4">
            <div
                class="bg-gray-900 rounded-2xl p-8 sm:p-12 text-white flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="max-w-xl">
                    <span class="text-xs font-bold tracking-widest text-teal-400 uppercase">For Trainers</span>
                    <h2 class="text-2xl sm:text-3xl font-bold mt-2 mb-3">
                        あなたの指導スキルを、必要とする人へ。
                    </h2>
                    <p class="text-gray-300 text-sm sm:text-base leading-relaxed">
                        会員登録時に「トレーナーとして登録」を選ぶだけで、すぐにプロフィールページを公開して予約受付を始められます。
                    </p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('register') }}"
                        class="inline-block px-8 py-4 bg-teal-500 hover:bg-teal-400 text-gray-950 font-bold rounded-lg transition">
                        トレーナーとして登録する
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
