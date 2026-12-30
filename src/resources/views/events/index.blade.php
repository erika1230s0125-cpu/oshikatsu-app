<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('イベント一覧') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <p class="mb-4 rounded-md bg-green-50 p-4 text-green-800">{{ session('success') }}</p>
            @endif

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('events.index') }}">
                    <label for="oshi_id">推しで絞り込む</label>
                    <select id="oshi_id" name="oshi_id" onchange="this.form.submit()" class="max-w-full rounded-md border-gray-300">
                        <option value="">すべて</option>
                        @foreach ($oshis as $oshi)
                            <option value="{{ $oshi->id }}" @selected(request('oshi_id') == $oshi->id)>{{ $oshi->name }}</option>
                        @endforeach
                    </select>
                </form>

                <x-link-button :href="route('events.create')">＋ イベントを登録する</x-link-button>
            </div>

            @if ($events->isEmpty())
                <p class="mt-6 rounded-lg bg-white p-8 text-center text-gray-600">
                    {{ request()->filled('oshi_id') ? 'この推しのイベントはありません。' : 'イベントはまだ登録されていません。' }}
                </p>
            @else
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($events as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>
            @endif

            <div class="mt-6">{{ $events->links() }}</div>
        </div>
    </div>
</x-app-layout>
