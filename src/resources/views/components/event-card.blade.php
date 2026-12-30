@props(['event'])

<a href="{{ route('events.show', $event) }}" class="block overflow-hidden rounded-lg bg-white shadow transition hover:shadow-lg">
    @if ($event->image_path)
        <img src="{{ Storage::url($event->image_path) }}" alt="{{ $event->title }}の写真" loading="lazy" class="h-40 w-full object-cover">
    @else
        <div class="flex h-40 items-center justify-center bg-pink-50 text-sm text-pink-400">写真なし</div>
    @endif

    <div class="space-y-2 p-4">
        <div class="flex items-center justify-between gap-2">
            <span class="truncate rounded-full bg-pink-100 px-3 py-1 text-xs text-pink-800">{{ $event->oshi->name }}</span>
            <span class="shrink-0 rounded-full px-3 py-1 text-xs {{ $event->is_attended ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ $event->is_attended ? '参加済み' : '参加予定' }}
            </span>
        </div>
        <h3 class="break-words font-bold text-gray-900">{{ $event->title }}</h3>
        <p class="text-sm text-gray-600">{{ $event->starts_at->format('Y/m/d H:i') }}</p>
    </div>
</a>
