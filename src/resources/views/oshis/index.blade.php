<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('推し一覧') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   @if (session('success'))
    <p class="mb-4 text-green-600">{{ session('success') }}</p>
@endif

<a href="{{ route('oshis.create') }}" class="text-blue-600">推しを登録する</a>

<ul class="mt-4">
    @forelse ($oshis as $oshi)
        <li class="border-b py-2">{{ $oshi->name }}</li>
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
