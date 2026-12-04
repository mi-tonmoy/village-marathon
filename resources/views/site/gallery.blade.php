@extends('layouts.site')

@section('title', 'গ্যালারি')
@section('meta_description', 'ভিলেজ ম্যারাথনের ছবি ও ভিডিও গ্যালারি — মুহূর্ত, অনুপ্রেরণা ও সম্প্রদায়ের গল্প।')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-primary via-primary to-action">
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-accent/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-14 text-white sm:px-6 lg:px-8 lg:py-20">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold ring-1 ring-white/20 backdrop-blur">
                <x-ui.icon name="play" class="h-4 w-4 text-accent" /> গ্যালারি
            </span>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">পথের আত্মাকে ধারণ করা</h1>
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-white/80">
                ভিলেজ ম্যারাথনের স্মরণীয় মুহূর্ত, ছবি ও অনুপ্রেরণামূলক ভিডিওগুলো এক জায়গায়।
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <x-ui.section-title align="left" eyebrow="ছবির গ্যালারি" title="ইভেন্টের মুহূর্তগুলো" />

        <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
            @forelse ($photos as $photo)
                <a href="{{ $photo->url }}" target="_blank" rel="noopener" data-lightbox
                   class="reveal group relative block overflow-hidden rounded-2xl border border-line bg-white">
                    <img src="{{ $photo->url }}" alt="{{ $photo->title }}" loading="lazy"
                         class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105">
                    <span class="absolute inset-0 flex items-end bg-gradient-to-t from-black/55 via-transparent to-transparent p-3 opacity-0 transition group-hover:opacity-100">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-white">
                            <x-ui.icon name="eye" class="h-4 w-4" /> দেখুন
                        </span>
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-line bg-white p-10 text-center text-muted">
                    শীঘ্রই ইভেন্টের ছবি যোগ করা হবে।
                </div>
            @endforelse
        </div>
    </section>

    <div data-lightbox-modal class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="ছবি দেখুন">
        <button type="button" data-lightbox-close aria-label="বন্ধ করুন" class="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
            <x-ui.icon name="x" class="h-5 w-5" />
        </button>
        <button type="button" data-lightbox-prev aria-label="আগের ছবি" class="absolute left-3 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:left-6">
            <x-ui.icon name="arrow-left" class="h-5 w-5" />
        </button>
        <button type="button" data-lightbox-next aria-label="পরের ছবি" class="absolute right-3 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:right-6">
            <x-ui.icon name="arrow-right" class="h-5 w-5" />
        </button>
        <figure class="flex max-h-full flex-col items-center gap-3">
            <img data-lightbox-img src="" alt="" class="max-h-[85vh] max-w-[92vw] rounded-lg object-contain shadow-2xl">
            <figcaption data-lightbox-caption class="text-center text-sm text-white/80"></figcaption>
        </figure>
    </div>

    <section class="bg-soft py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-title align="left" eyebrow="ভিডিও" title="ভিডিও গ্যালারি"
                subtitle="ভিলেজ ম্যারাথনের ভিডিও গল্প ও অনুপ্রেরণা।" />

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($videos as $video)
                    <div class="reveal overflow-hidden rounded-2xl border border-line bg-white shadow-sm">
                        <div class="aspect-video w-full bg-black">
                            <iframe class="h-full w-full" src="https://www.youtube.com/embed/{{ $video['id'] }}"
                                    title="{{ $video['title'] }}" loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                        </div>
                        <div class="p-4">
                            <h2 class="line-clamp-2 text-sm font-semibold text-ink">{{ $video['title'] }}</h2>
                        </div>
                    </div>
                @empty
                    <x-ui.card class="sm:col-span-2 lg:col-span-3">
                        <p class="text-center text-muted">শীঘ্রই ভিডিও যোগ করা হবে।</p>
                    </x-ui.card>
                @endforelse
            </div>
        </div>
    </section>
@endsection