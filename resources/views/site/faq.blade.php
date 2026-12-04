@extends('layouts.site')

@section('title', 'প্রায়শই জিজ্ঞাসিত প্রশ্ন')
@section('meta_description', 'ভিলেজ ম্যারাথন নিবন্ধন, বিকাশ পেমেন্ট, BIB নম্বর ও রেস সংক্রান্ত সাধারণ প্রশ্নের উত্তর।')

@section('content')
    <section class="bg-soft">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <x-ui.section-title eyebrow="প্রশ্নোত্তর" title="প্রায়শই জিজ্ঞাসিত প্রশ্ন"
                subtitle="নিবন্ধন, পেমেন্ট ও BIB নম্বর নিয়ে সাধারণ প্রশ্নের উত্তর এখানে পাবেন।" />
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:py-16">
        <div class="space-y-3">
            @foreach ($faqs as $index => $faq)
                <details class="group rounded-2xl border border-line bg-white p-5 open:bg-lightgreen/40" @if ($index === 0) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-semibold text-ink">
                        <span>{{ $faq['q'] }}</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-lightgreen text-primary transition group-open:rotate-180">
                            <x-ui.icon name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>

        <div class="mt-10 rounded-2xl border border-line bg-soft p-6 text-center">
            <p class="text-sm text-muted">আপনার প্রশ্নের উত্তর পাননি?</p>
            <x-ui.button :href="route('contact')" class="mt-4" variant="secondary" icon="message">আমাদের লিখুন</x-ui.button>
        </div>
    </section>
@endsection