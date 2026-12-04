@extends('layouts.admin')

@section('title', 'গ্যালারি')
@section('heading', 'গ্যালারি ছবি')

@section('content')
    <div class="space-y-6">
        <x-ui.card>
            <h2 class="text-lg font-bold text-ink">নতুন ছবি যোগ করুন</h2>
            <p class="mt-1 text-sm text-muted">একসাথে একাধিক ছবি নির্বাচন করে আপলোড করতে পারবেন।</p>

            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                @csrf
                <input type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple required
                       class="block w-full cursor-pointer rounded-xl border {{ $errors->has('images') || $errors->has('images.*') ? 'border-red-400' : 'border-line' }} bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-lightgreen file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-primary hover:file:bg-primary hover:file:text-white">
                <x-ui.button type="submit" icon="upload" class="shrink-0">আপলোড করুন</x-ui.button>
            </form>
            @error('images') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            @error('images.*') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            <p class="mt-2 text-xs text-muted">JPG, PNG বা WEBP — প্রতিটি সর্বোচ্চ ৫ MB।</p>
        </x-ui.card>

        <div>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-ink">গ্যালারির ছবি</h2>
                <span class="text-sm text-muted">মোট {{ bangla_number($images->count()) }}টি</span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @forelse ($images as $image)
                    <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-sm">
                        <div class="relative aspect-square bg-soft">
                            <img src="{{ $image->url }}" alt="{{ $image->title }}" loading="lazy"
                                 class="h-full w-full object-cover">
                            @unless ($image->is_active)
                                <span class="absolute left-2 top-2 rounded-full bg-black/60 px-2 py-0.5 text-[11px] font-semibold text-white">নিষ্ক্রিয়</span>
                            @endunless
                        </div>
                        <div class="p-3">
                            <p class="truncate text-sm font-semibold text-ink" title="{{ $image->title }}">{{ $image->title ?: 'শিরোনামহীন' }}</p>
                            <p class="mt-0.5 text-xs text-muted">ক্রম: {{ bangla_number($image->sort_order) }}</p>
                            <div class="mt-3 flex items-center justify-between">
                                <a href="{{ route('admin.gallery.edit', $image) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:text-action">
                                    <x-ui.icon name="edit" class="h-3.5 w-3.5" /> সম্পাদনা
                                </a>
                                <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" onsubmit="return confirm('এই ছবিটি মুছে ফেলবেন?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 text-xs font-semibold text-red-500 hover:text-red-600">
                                        <x-ui.icon name="trash" class="h-3.5 w-3.5" /> মুছুন
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <x-ui.card class="col-span-full">
                        <p class="py-6 text-center text-muted">এখনো কোনো ছবি নেই। উপরে ছবি আপলোড করুন।</p>
                    </x-ui.card>
                @endforelse
            </div>
        </div>
    </div>
@endsection