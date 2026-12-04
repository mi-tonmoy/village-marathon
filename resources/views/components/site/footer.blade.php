@php
    $settings = app(\App\Services\SettingService::class);
    $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    $year = $settings->get('event_year', '2027');
    $socials = [
        ['key' => 'facebook_url', 'icon' => 'facebook', 'label' => 'ফেসবুক'],
        ['key' => 'youtube_url', 'icon' => 'youtube', 'label' => 'ইউটিউব'],
        ['key' => 'instagram_url', 'icon' => 'instagram', 'label' => 'ইনস্টাগ্রাম'],
        ['key' => 'linkedin_url', 'icon' => 'linkedin', 'label' => 'লিঙ্কডইন'],
    ];
@endphp

<footer class="bg-primary text-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="" class="h-12 w-12 rounded-full bg-white object-contain p-0.5 ring-2 ring-white/25">
                    <span class="text-lg font-bold">{{ $eventName }}</span>
                </a>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-white/75">
                    একসাথে দৌড়াই, সুস্থ সমাজ গড়ি। গ্রামীণ পথের নির্মল চেতনায় স্বাস্থ্য, সম্প্রীতি ও সবুজ ভবিষ্যতের জন্য আমাদের যাত্রা।
                </p>
                <div class="mt-6 space-y-2 text-sm text-white/80">
                    <p class="flex items-center gap-2">
                        <x-ui.icon name="map-pin" class="h-4 w-4 text-accent" />
                        {{ $settings->get('contact_address', 'কুয়াদা বাজার, মনিরামপুর, যশোর, বাংলাদেশ।') }}
                    </p>
                    <p class="flex items-center gap-2">
                        <x-ui.icon name="mail" class="h-4 w-4 text-accent" />
                        <a href="mailto:{{ $settings->get('contact_email', 'contact@villagemarathon.org') }}" class="hover:text-accent">
                            {{ $settings->get('contact_email', 'contact@villagemarathon.org') }}
                        </a>
                    </p>
                    <p class="flex items-center gap-2">
                        <x-ui.icon name="phone" class="h-4 w-4 text-accent" />
                        <a href="tel:{{ preg_replace('/\s+/', '', $settings->get('contact_phone', '')) }}" class="hover:text-accent">
                            {{ $settings->get('contact_phone', '+৮৮০ ১৯১৬ ০০৬ ৮৮৬') }}
                        </a>
                    </p>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-accent">দ্রুত লিঙ্ক</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('about') }}" class="hover:text-accent">আমাদের সম্পর্কে</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-accent">নিবন্ধন</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-accent">গ্যালারি</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-accent">প্রশ্নোত্তর</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-accent">যোগাযোগ</a></li>
                    <li><a href="{{ route('status') }}" class="hover:text-accent">রেজিস্ট্রেশন স্ট্যাটাস</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-accent">আমাদের সাথে থাকুন</h2>
                <p class="mt-4 text-sm text-white/75">সর্বশেষ আপডেট পেতে আমাদের সামাজিক যোগাযোগমাধ্যমে যুক্ত থাকুন।</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    @foreach ($socials as $social)
                        @php $url = $settings->get($social['key']); @endphp
                        @if ($url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                               class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-accent hover:text-primary"
                               aria-label="{{ $social['label'] }}">
                                <x-ui.icon :name="$social['icon']" class="h-5 w-5" />
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/15 pt-6 text-sm text-white/60 sm:flex-row">
            <p>© {{ bangla_number($year) }} {{ $eventName }}। সর্বস্বত্ব সংরক্ষিত।</p>
            <p class="flex items-center gap-2">
                <x-ui.icon name="leaf" class="h-4 w-4 text-accent" />
                সুস্থ সমাজ, সক্রিয় মানুষ, সুন্দর বাংলাদেশ
            </p>
        </div>
    </div>
</footer>