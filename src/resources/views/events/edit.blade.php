<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            予定を編集する
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
    <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data">
                        @csrf

                        @method('PUT')

                        {{-- 推し（必須） --}}
                        <div class="mb-4">
                            <x-input-label for="oshi_id" value="推し（必須）" />
                            <select id="oshi_id" name="oshi_id" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">選んでください</option>
                                @foreach ($oshis as $oshi)
                                    <option value="{{ $oshi->id }}" @selected(old('oshi_id', $event->oshi_id) == $oshi->id)>{{ $oshi->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('oshi_id')" class="mt-2" />
                        </div>

                        {{-- イベント名（必須） --}}
                        <div class="mb-4">
                            <x-input-label for="title" value="イベント名（必須）" />
                            <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title', $event->title)" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        {{-- 日時（必須） --}}
                        <div class="mb-4">
                            <x-input-label for="starts_at" value="日時（必須）" />
                            <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full" :value="old('starts_at', $event->starts_at->format('Y-m-d\TH:i'))" />
                            <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
                        </div>

                        {{-- 場所 --}}
                        <div class="mb-4">
                            <x-input-label for="location" value="場所" />
                            <x-text-input id="location" name="location" class="mt-1 block w-full" :value="old('location', $event->location)" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        {{-- 詳細 --}}
                        <div class="mb-4">
                            <x-input-label for="description" value="詳細" />
                            <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $event->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        {{-- 画像 --}}
                        @if ($event->image_path)
                        <p class="text-sm text-gray-600">新しい写真を選ぶと、いまの写真と入れかわります。</p>
                        <img src="{{ Storage::url($event->image_path) }}" alt="いまの写真" class="mt-2 max-w-xs rounded">
                        @endif
                        <div class="mb-4">
                            <x-input-label for="image" value="写真（JPEG・PNG・WebP、5MBまで）" />
                            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full">
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        {{-- 感想 --}}
                        <div class="mb-4">
                            <x-input-label for="comment" value="感想" />
                            <textarea id="comment" name="comment" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('comment', $event->comment) }}</textarea>
                            <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                        </div>

                        <x-primary-button>更新する</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
