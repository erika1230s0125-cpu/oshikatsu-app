<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            イベント詳細
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   @if (session('success'))
    <p class="mb-4 text-green-600">{{ session('success') }}</p>
@endif
                   @if (session('error'))
    <p class="mb-4 text-red-600">{{ session('error') }}</p>
@endif
    <h3 class="text-2xl font-bold">{{ $event->title }}</h3>
                    @if ($event->image_path)
                        <img src="{{ Storage::url($event->image_path) }}" alt="{{ $event->title }}の写真" class="mt-4 max-w-full rounded">
                    @endif

                    <dl class="mt-4 space-y-4">
                        <div>
                            <dt class="font-semibold">推し</dt>
                            <dd>{{ $event->oshi->name }}</dd>
                        </div>

                        <div>
                            <dt class="font-semibold">日時</dt>
                            <dd>{{ $event->starts_at->format('Y/m/d H:i') }}</dd>
                        </div>

                        <div>
                            <dt class="font-semibold">場所</dt>
                            <dd>{{ $event->location ?? '未入力' }}</dd>
                        </div>

                        <div>
                            <dt class="font-semibold">参加状態</dt>
                            <dd>{{ $event->is_attended ? '参加済み' : '参加予定' }}</dd>
                        </div>

                        <div>
                            <dt class="font-semibold">詳細</dt>
                            <dd class="whitespace-pre-line">{{ $event->description ?? '未入力' }}</dd>
                        </div>

                        <div>
                            <dt class="font-semibold">感想</dt>
                            <dd class="whitespace-pre-line">{{ $event->comment ?? '未入力' }}</dd>
                        </div>
                    </dl>

                    @can('update', $event)
                        <div class="mt-6 flex items-center gap-4">
                            <a href="{{ route('events.edit', $event) }}" class="text-blue-600">編集</a>

                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('この予定を削除しますか？')">
                        @csrf
                        @method('DELETE')
            <button type="submit" class="text-red-600">削除</button>
        </form>
    </div>
@endcan

                    <a href="{{ route('events.index') }}" class="mt-6 inline-block text-blue-600">一覧に戻る</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
