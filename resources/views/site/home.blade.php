@extends('layouts.site')

@section('title', 'হোম')

@section('content')
    @php
        $settings = app(\App\Services\SettingService::class);
        $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
        $eventDate = $settings->get('event_date', '১ মার্চ, ২০২৭');
        $eventIso = $settings->get('event_date_iso', '2027-03-01');
        $venue = $settings->get('event_venue', 'কুয়াদা বাজার, মনিরামপুর, যশোর');
        $eventRoute = $settings->get('event_route');
        $capacityPercent = $capacity['capacity'] > 0 ? min(100, (int) round($capacity['active'] / $capacity['capacity'] * 100)) : 0;
        $values = config('marathon.values');
        $features = config('marathon.features');
    @endphp

    <section class="relative overflow-hidden hero-mesh">
        <div class="absolute inset-0 hero-grid opacity-50"></div>
        <div class="relative mx-auto grid max-w-7xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-24">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-sm font-semibold text-primary ring-1 ring-line">
                    <span class="h-2 w-2 rounded-full bg-accent"></span>
                    দৌড়াই, এগিয়ে যাই —
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.15] text-primary sm:text-5xl lg:text-6xl">
                    {{ $eventName }}
                </h1>
                <p class="mt-4 max-w-xl text-lg leading-relaxed text-muted">
                    সুস্থ সমাজ, সক্রিয় মানুষ, সুন্দর বাংলাদেশ
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <span class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-ink shadow-sm ring-1 ring-line">
                        <x-ui.icon name="calendar" class="h-4 w-4 text-action" />
                        {{ $eventDate }}
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-ink shadow-sm ring-1 ring-line">
                        <x-ui.icon name="map-pin" class="h-4 w-4 text-action" />
                        {{ $venue }}
                    </span>
                    @if ($eventRoute)
                        <span class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-ink shadow-sm ring-1 ring-line">
                            <x-ui.icon name="map" class="h-4 w-4 text-action" />
                            {{ $eventRoute }}
                        </span>
                    @endif
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @if ($capacity['can_register'])
                        <x-ui.button :href="route('register')" size="lg" icon="arrow-right" iconRight>এখনই নিবন্ধন করুন</x-ui.button>
                    @else
                        <x-ui.button :href="route('status')" size="lg" variant="secondary" icon="search">স্ট্যাটাস দেখুন</x-ui.button>
                    @endif
                    <x-ui.button :href="route('about')" size="lg" variant="ghost">আমাদের সম্পর্কে জানুন</x-ui.button>
                </div>

                <div class="mt-9 max-w-md">
                    <div class="flex items-center justify-between text-xs font-medium text-muted">
                        <span>নিবন্ধিত অংশগ্রহণকারী</span>
                        <span>{{ bangla_number($capacity['active']) }} / {{ bangla_number($capacity['capacity']) }}</span>
                    </div>
                    <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-white ring-1 ring-line">
                        <div class="h-full rounded-full bg-gradient-to-r from-action to-accent transition-all" style="width: {{ $capacityPercent }}%"></div>
                    </div>
                    @if ($capacity['is_full'])
                        <p class="mt-2 text-xs font-semibold text-red-600">ক্যাপাসিটি পূর্ণ — রেজিস্ট্রেশন বন্ধ।</p>
                    @elseif (! $capacity['is_open'])
                        <p class="mt-2 text-xs font-semibold text-amber-600">রেজিস্ট্রেশন সাময়িকভাবে বন্ধ।</p>
                    @else
                        <p class="mt-2 text-xs text-muted">আরও {{ bangla_number($capacity['remaining']) }}টি স্লট বাকি।</p>
                    @endif
                </div>
            </div>

            <div class="reveal">
                <div class="relative overflow-hidden rounded-[2rem] shadow-xl">
                    <img src="{{ asset('images/run-3.jpg') }}" alt="কুয়াশায় গ্রামীণ পথে ভিলেজ ম্যারাথনের দৌড়বিদরা" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary/95 via-primary/80 to-primary/40"></div>
                    <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-accent/20 blur-2xl"></div>
                    <div class="relative p-8 text-white sm:p-10">
                        <div class="flex items-center justify-between">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-16 w-16 rounded-full bg-white object-contain p-1 shadow-sm">
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold tracking-wide text-primary shadow-sm">
                                {{ bangla_number($settings->get('event_year', '2027')) }}
                            </span>
                        </div>
                        <p class="mt-6 text-sm font-medium uppercase tracking-[0.2em] text-accent">রেস ডে</p>
                        <p class="mt-1 text-2xl font-extrabold">{{ $eventDate }}</p>
                        <p class="mt-1 flex items-center gap-2 text-sm text-white/75">
                            <x-ui.icon name="map-pin" class="h-4 w-4 text-accent" /> {{ $venue }}
                        </p>
                        @if ($eventRoute)
                            <p class="mt-1 flex items-center gap-2 text-sm text-white/75">
                                <x-ui.icon name="map" class="h-4 w-4 text-accent" /> {{ $eventRoute }}
                            </p>
                        @endif

                        <div class="mt-8" data-countdown="{{ \Illuminate\Support\Carbon::parse($eventIso)->toIso8601String() }}">
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-white/60">শুরু হতে বাকি</p>
                            <div class="grid grid-cols-4 gap-2 text-center sm:gap-3">
                                @foreach ([['days', 'দিন'], ['hours', 'ঘণ্টা'], ['minutes', 'মিনিট'], ['seconds', 'সেকেন্ড']] as [$unit, $label])
                                    <div class="rounded-xl bg-white/10 px-2 py-3">
                                        <span data-unit="{{ $unit }}" class="block text-xl font-bold tracking-tight sm:text-2xl">০০</span>
                                        <span class="text-[11px] text-white/60">{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-8 flex items-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-sm text-white/80">
                            <x-ui.icon name="ticket" class="h-5 w-5 text-accent" />
                            <span>অনুমোদিত পেমেন্টের পর ইমেইলে ৫-ডিজিটের BIB নম্বর পাবেন।</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="grid gap-14 lg:grid-cols-2 lg:items-stretch lg:gap-20">
            <div class="reveal relative h-full">
                <div class="h-full overflow-hidden rounded-[2rem] border border-line shadow-md">
                    <img src="{{ asset('images/about-village.jpg') }}" alt="গ্রামীণ পথে ম্যারাথনে দৌড়" class="h-full min-h-[22rem] w-full object-cover">
                </div>
                <span class="absolute right-4 top-4 inline-flex items-center gap-2 rounded-full bg-white/95 px-4 py-1.5 text-xs font-semibold text-primary shadow-sm">
                    <x-ui.icon name="leaf" class="h-4 w-4 text-action" /> সবুজ আয়োজন
                </span>
            </div>

            <div class="reveal">
                <x-ui.section-title align="left" eyebrow="আমাদের সম্পর্কে" title="ভিলেজ ম্যারাথন কী?" />
                <p class="mt-4 text-base leading-relaxed text-muted">
                    {{ config('marathon.about.intro') }}
                </p>
                <p class="mt-4 text-lg font-semibold text-primary">“{{ config('marathon.about.tagline') }}”</p>
                <div class="mt-6 grid gap-2.5">
                    @foreach ($values as $value)
                        <div class="flex items-center gap-3 rounded-xl border border-line bg-lightgreen/50 p-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                <x-ui.icon :name="$value['icon']" class="h-4 w-4" />
                            </span>
                            <span class="text-sm font-semibold text-ink">{{ $value['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <x-ui.button :href="route('about')" variant="secondary" class="mt-6" icon="arrow-right" iconRight>আরও জানুন</x-ui.button>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-soft py-16 lg:py-24">
        <div class="pointer-events-none absolute -right-24 top-10 h-64 w-64 rounded-full bg-accent/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-64 w-64 rounded-full bg-primary/5 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-ui.section-title eyebrow="বিশেষ আকর্ষণ" title="রেসের বিশেষ আকর্ষণ"
                    subtitle="স্বাস্থ্য, সম্প্রীতি ও স্থায়িত্বকে কেন্দ্র করে সাজানো আমাদের আয়োজন।" />
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($features as $feature)
                    <div class="reveal group rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-lightgreen text-primary transition group-hover:bg-primary group-hover:text-white">
                            <x-ui.icon :name="$feature['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-ink">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $feature['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8 lg:pt-24">
        <div class="reveal relative overflow-hidden rounded-[2rem] bg-primary px-6 py-12 text-white shadow-sm sm:px-12 lg:py-16">
            <img src="{{ asset('images/run-5.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/60"></div>
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-accent/20 blur-2xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-3xl font-extrabold sm:text-4xl">এই দৌড়ে অংশ নিতে চান?</h2>
                    <p class="mt-2 text-white/75">এখনই নিবন্ধন করে নিজের নাম নিশ্চিত করুন!</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <x-ui.button :href="route('register')" variant="light" size="lg" icon="arrow-right" iconRight>নিবন্ধন করুন</x-ui.button>
                    <x-ui.button :href="route('status')" variant="ghost" size="lg" class="text-white hover:bg-white/10">স্ট্যাটাস দেখুন</x-ui.button>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div class="reveal">
                <x-ui.section-title align="left" eyebrow="ভিডিও গ্যালারি" title="পথের আত্মা, এক নজরে"
                    subtitle="ভিলেজ ম্যারাথনের মুহূর্ত ও অনুপ্রেরণামূলক ভিডিওগুলো দেখুন।" />
                <x-ui.button :href="route('gallery')" variant="secondary" class="mt-6" icon="play">সব ভিডিও দেখুন</x-ui.button>
            </div>
            <div class="reveal grid gap-4 sm:grid-cols-2">
                @foreach ([['img' => 'run-2.jpg', 'label' => 'কুয়াশায় ভোরের দৌড়'], ['img' => 'run-5.jpg', 'label' => 'গ্রামের পথে সম্প্রদায়']] as $photo)
                    <a href="{{ route('gallery') }}" class="group relative overflow-hidden rounded-2xl border border-line">
                        <img src="{{ asset('images/'.$photo['img']) }}" alt="{{ $photo['label'] }}"
                             class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 text-primary shadow-sm transition group-hover:scale-110">
                                <x-ui.icon name="play" class="h-5 w-5" />
                            </span>
                        </div>
                        <p class="absolute bottom-3 left-4 right-4 text-sm font-semibold text-white">{{ $photo['label'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection