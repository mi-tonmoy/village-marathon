@extends('layouts.admin')

@section('title', 'ছবি সম্পাদনা')
@section('heading', 'ছবি সম্পাদনা')

@section('content')
    <div class="mx-auto max-w-2xl space-y-5">
        <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-primary">
            <x-ui.icon name="arrow-left" class="h-4 w-4" /> ফিরে যান
        </a>

        <x-ui.card>
            <div class="overflow-hidden rounded-xl border border-line">
                <img src="{{ $image->url }}" alt="{{ $image->title }}" class="h-56 w-full object-cover">
            </div>

            <form method="POST" action="{{ route('admin.gallery.update', $image) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-ink">শিরোনাম / Alt টেক্সট</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $image->title) }}"
                           class="mt-1 w-full rounded-xl border {{ $errors->has('title') ? 'border-red-400' : 'border-line' }} bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-ink">ক্রম (ছোট সংখ্যা আগে দেখাবে)</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $image->sort_order) }}"
                           class="mt-1 w-full rounded-xl border {{ $errors->has('sort_order') ? 'border-red-400' : 'border-line' }} bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                    @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-ink">ছবি পরিবর্তন (ঐচ্ছিক)</label>
                    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
                           class="mt-1 block w-full cursor-pointer rounded-xl border {{ $errors->has('image') ? 'border-red-400' : 'border-line' }} bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-lightgreen file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-primary hover:file:bg-primary hover:file:text-white">
                    @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-sm font-medium text-ink">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $image->is_active)) class="rounded border-line text-action focus:ring-action">
                    সক্রিয় (গ্যালারি পেজে দেখানো হবে)
                </label>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit" icon="check">আপডেট করুন</x-ui.button>
                    <x-ui.button :href="route('admin.gallery.index')" variant="ghost">বাতিল</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection