<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('イベント一覧') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   @if (session('success'))
    <p class="mb-4 text-green-600">{{ session('success') }}</p>
@endif

<a href="{{ route('events.create') }}" class="text-blue-600">イベントを登録する</a>

<form method="GET" action="{{ route('events.index') }}" class="mt-4">
    <label for="oshi_id">推しで絞り込む</label>
    <select id="oshi_id" name="oshi_id" onchange="this.form.submit()" class="rounded-md border-gray-300">
        <option value="">すべて</option>
        @foreach ($oshis as $oshi)
            <option value="{{ $oshi->id }}" @selected(request('oshi_id') == $oshi->id)>{{ $oshi->name }}</option>
        @endforeach
    </select>
</form>

<ul class="mt-4">
    @forelse ($events as $event)
        <li class="border-b py-2">
            {{ $event->starts_at->format('Y/m/d H:i') }}
            {{ $event->oshi->name }}
            <a href="{{ route('events.show', $event) }}" class="text-blue-600">{{ $event->title }}</a>
        </li>
    @empty
    <li>{{ request()->filled('oshi_id') ? 'この推しのイベントはありません。' : 'イベントはまだ登録されていません。' }}</li>
    @endforelse
</ul>

{{ $events->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
