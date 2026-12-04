@extends('layouts.site')

@section('title', 'নিবন্ধন সফল')

@section('content')
    @php
        $settings = app(\App\Services\SettingService::class);
        $eventDate = $settings->get('event_date', '১ মার্চ, ২০২৭');
        $venue = $settings->get('event_venue', 'কুয়াদা বাজার, মনিরামপুর, যশোর');
        $eventRoute = $settings->get('event_route');
    @endphp

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:py-16">
        <x-ui.card class="text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-lightgreen text-action">
                <x-ui.icon name="check-circle" class="h-9 w-9" />
            </span>
            <h1 class="mt-5 text-2xl font-extrabold text-primary sm:text-3xl">আপনার নিবন্ধন গ্রহণ করা হয়েছে</h1>
            <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-muted">
                ধন্যবাদ, {{ $registration->full_name }}! আমাদের কর্মকর্তারা আপনার বিকাশ পেমেন্ট যাচাই করছেন। অনুমোদনের পর BIB নম্বর ইমেইলে পাঠানো হবে।
            </p>

            <div class="mt-6 rounded-2xl border border-dashed border-action/40 bg-lightgreen/60 p-6">
                <p class="text-xs font-semibold uppercase tracking-wide text-primary/70">স্ট্যাটাস দেখার মোবাইল নম্বর</p>
                <p class="mt-2 font-en text-3xl font-extrabold tracking-wide text-primary">{{ $registration->phone }}</p>
                <p class="mt-2 text-xs text-muted">এই নম্বরটি ব্যবহার করে যেকোনো সময় নিবন্ধনের স্ট্যাটাস দেখতে পারবেন।</p>
            </div>

            <div class="mt-6 flex justify-center">
                <x-ui.badge :status="$registration->payment_status" />
            </div>

            <dl class="mt-8 grid gap-3 text-left sm:grid-cols-2">
                <div class="rounded-xl bg-soft p-4">
                    <dt class="text-xs text-muted">রেস ক্যাটাগরি</dt>
                    <dd class="mt-1 font-semibold text-ink">{{ $registration->raceCategory?->name_bn }}</dd>
                </div>
                <div class="rounded-xl bg-soft p-4">
                    <dt class="text-xs text-muted">পরিশোধিত ফি</dt>
                    <dd class="mt-1 font-semibold text-ink">{{ taka($registration->amount) }}</dd>
                </div>
                <div class="rounded-xl bg-soft p-4">
                    <dt class="text-xs text-muted">ইভেন্ট তারিখ</dt>
                    <dd class="mt-1 font-semibold text-ink">{{ $eventDate }}</dd>
                </div>
                <div class="rounded-xl bg-soft p-4">
                    <dt class="text-xs text-muted">ভেন্যু</dt>
                    <dd class="mt-1 font-semibold text-ink">{{ $venue }}</dd>
                </div>
                @if ($eventRoute)
                    <div class="rounded-xl bg-soft p-4">
                        <dt class="text-xs text-muted">রুট</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $eventRoute }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-8 rounded-2xl border border-line p-5 text-left">
                <h2 class="text-sm font-bold text-primary">পরবর্তী ধাপ</h2>
                <ol class="mt-3 space-y-2 text-sm text-muted">
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-lightgreen text-xs font-bold text-primary">১</span> কর্মকর্তারা বিকাশ অ্যাপে আপনার TrxID যাচাই করবেন।</li>
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-lightgreen text-xs font-bold text-primary">২</span> অনুমোদনের পর ৫-ডিজিটের BIB নম্বর ইমেইলে পাঠানো হবে।</li>
                    <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-lightgreen text-xs font-bold text-primary">৩</span> যেকোনো সময় স্ট্যাটাস পেজে আপনার অবস্থা দেখতে পারবেন।</li>
                </ol>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <x-ui.button :href="route('status')" icon="search" variant="secondary">স্ট্যাটাস দেখুন</x-ui.button>
                <x-ui.button :href="route('home')" variant="ghost">হোমে ফিরুন</x-ui.button>
            </div>
        </x-ui.card>
    </section>
@endsection