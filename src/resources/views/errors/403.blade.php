<x-guest-layout>
    <div class="text-center">
        <h1 class="text-xl font-bold">このページは見られません</h1>
        <p class="mt-2 text-gray-600">ほかの人のデータか、見る権限のないページです。</p>
        <a href="{{ route('events.index') }}" class="mt-4 inline-block text-pink-600">イベント一覧に戻る</a>
    </div>
</x-guest-layout>
