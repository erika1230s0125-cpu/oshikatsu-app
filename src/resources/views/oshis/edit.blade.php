<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('推しを編集する') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
    <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('oshis.update', $oshi) }}">
    @csrf   {{-- CSRF対策 --}}

    @method('PUT')  {{-- PUTメソッドを指定 --}}

    <x-input-label for="name" value="推しの名前" />
    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $oshi->name)" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />

    <x-primary-button class="mt-4">更新する</x-primary-button>
</form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
