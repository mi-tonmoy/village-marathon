@extends('layouts.site')

@section('title', 'আমাদের সম্পর্কে')
@section('meta_description', 'ভিলেজ ম্যারাথনের লক্ষ্য, মূল স্তম্ভ ও অঙ্গীকার — স্বাস্থ্য, সম্প্রীতি ও সবুজ ভবিষ্যতের জন্য একটি সম্প্রদায়-চালিত দৌড় আন্দোলন।')

@section('content')
    @php
        $settings = app(\App\Services\SettingService::class);
        $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    @endphp

    <section class="relative overflow-hidden">
        <img src="{{ asset('images/about-road.jpg') }}" alt="সবুজ মাঠের মাঝে গ্রামীণ পথ" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/80 via-primary/70 to-primary/90"></div>
        <div class="relative mx-auto max-w-4xl px-4 py-16 text-center text-white sm:px-6 lg:py-24">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/20 backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-accent"></span> আমাদের সম্পর্কে
            </span>
            <h1 class="mt-5 text-4xl font-extrabold leading-tight sm:text-5xl">গ্রামীণ পথের নির্মল চেতনায় দৌড়ান</h1>
            <p class="mx-auto mt-5 max-w-2xl text-lg leading-relaxed text-white/80">{{ config('marathon.about.intro') }}</p>
            <p class="mt-4 text-lg font-semibold text-accent">“{{ config('marathon.about.tagline') }}”</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="reveal">
            <x-ui.section-title eyebrow="আমাদের মূল স্তম্ভ" title="ভিলেজ ম্যারাথনের চালিকাশক্তি কী?"
                subtitle="ছয়টি মূল স্তম্ভ আমাদের প্রতিটি পদক্ষেপকে পথ দেখায়।" />
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('marathon.pillars') as $pillar)
                <div class="reveal rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-lightgreen text-primary">
                        <x-ui.icon :name="$pillar['icon']" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-lg font-bold text-ink">{{ $pillar['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $pillar['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-soft py-16 lg:py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div class="reveal">
                <x-ui.section-title align="left" eyebrow="আমাদের অঙ্গীকার" title="একটি সবুজতর, স্বাস্থ্যকর ভবিষ্যৎ গড়া" />
                <p class="mt-4 text-base leading-relaxed text-muted">
                    আমরা ক্রীড়াবিদদের নিরাপত্তা, পরিবেশগত স্থায়িত্ব এবং সামাজিক উন্নয়নকে অগ্রাধিকার দিয়ে বিশ্বমানের অনুষ্ঠান আয়োজনে প্রতিশ্রুতিবদ্ধ। আমাদের আয়োজিত প্রতিটি ম্যারাথনে শ্রেষ্ঠত্বের প্রতি আমাদের অঙ্গীকারই আমাদের অগ্রগতিতে প্রতিফলিত হয়।
                </p>
                <div class="mt-6 space-y-3">
                    @foreach (['অংশগ্রহণকারীদের নিরাপত্তা ও চিকিৎসা সহায়তা', 'পরিবেশবান্ধব ও দায়িত্বশীল আয়োজন', 'স্থানীয় সম্প্রদায়ের সম্পৃক্ততা ও উন্নয়ন'] as $item)
                        <p class="flex items-start gap-3 text-sm text-ink">
                            <x-ui.icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-action" />
                            {{ $item }}
                        </p>
                    @endforeach
                </div>
            </div>

            <div class="reveal">
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach (config('marathon.stats') as $stat)
                        <div class="rounded-2xl border border-line bg-white p-6 text-center transition hover:-translate-y-0.5 hover:shadow-md">
                            <p class="text-3xl font-extrabold text-primary">{{ $stat['value'] }}</p>
                            <p class="mt-2 text-xs font-medium text-muted">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="reveal relative overflow-hidden rounded-[2rem] bg-primary px-6 py-12 text-white shadow-sm sm:px-12 lg:py-16">
            <img src="{{ asset('images/run-3.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/60"></div>
            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-accent/20 blur-2xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-3xl font-extrabold sm:text-4xl">{{ $eventName }}-এ অংশ নিন</h2>
                    <p class="mt-2 text-white/75">আপনার প্রতিটি পদক্ষেপ একটি সুস্থ, সম্প্রীতিপূর্ণ সমাজ গড়তে সাহায্য করে।</p>
                </div>
                <x-ui.button :href="route('register')" variant="light" size="lg" icon="arrow-right" iconRight>এখনই নিবন্ধন করুন</x-ui.button>
            </div>
        </div>
    </section>
@endsection