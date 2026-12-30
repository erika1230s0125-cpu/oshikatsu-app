<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('推し一覧') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
    <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   @if (session('success'))
    <p class="mb-4 text-green-600">{{ session('success') }}</p>
@endif
                   @if (session('error'))
    <p class="mb-4 text-red-600">{{ session('error') }}</p>
@endif

<x-link-button :href="route('oshis.create')">＋ 推しを登録する</x-link-button>

<ul class="mt-4">
    @forelse ($oshis as $oshi)
    <li class="flex items-center justify-between border-b py-2">
    <span class="min-w-0 break-words">{{ $oshi->name }}</span>

    <div class="flex shrink-0 items-center gap-4">
        <a href="{{ route('oshis.edit', $oshi) }}" class="text-blue-600">編集</a>

        <form method="POST" action="{{ route('oshis.destroy', $oshi) }}" onsubmit="return confirm('この推しを削除しますか？')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600">削除</button>
        </form>
    </div>
        </li>
    @empty
        <li>推しはまだ登録されていません。</li>
    @endforelse
</ul>

{{ $oshis->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
