<x-layout>
    <x-slot:title>予約一覧</x-slot:title>

    <h1 class="text-xl font-bold mb-6">予約一覧</h1>

    <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b text-gray-600">
                <tr>
                    <th class="px-4 py-3">予約日時</th>
                    <th class="px-4 py-3">担当トレーナー</th>
                    <th class="px-4 py-3">予約者名</th>
                    <th class="px-4 py-3">料金</th>
                    <th class="px-4 py-3">ステータス</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($reservations as $reservation)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ $reservation->reserved_at->format('Y/m/d H:i') }}
                            〜 {{ $reservation->end_at->format('H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('trainers.show', $reservation->trainer) }}"
                                class="text-orange-600 hover:underline">
                                {{ $reservation->trainer->name }}
                            </a>
                        </td>
                        <td class="px-4 py-3">{{ $reservation->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ number_format($reservation->trainer->price) }}円
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span
                                class="text-xs px-2.5 py-1 rounded-full font-medium {{ $reservation->status->badgeClass() }}">
                                {{ $reservation->status->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('reservations.show', $reservation) }}"
                                class="text-sm text-gray-600 hover:text-gray-900 underline">
                                詳細
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            予約はまだありません。
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $reservations->links() }}
    </div>
</x-layout>
