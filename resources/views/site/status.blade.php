@extends('layouts.site')

@section('title', 'রেজিস্ট্রেশন স্ট্যাটাস')
@section('meta_description', 'আপনার মোবাইল নম্বর দিয়ে ভিলেজ ম্যারাথন নিবন্ধনের অবস্থা ও BIB নম্বর দেখুন।')

@section('content')
    <section class="bg-soft">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <x-ui.section-title eyebrow="স্ট্যাটাস লুকআপ" title="রেজিস্ট্রেশন স্ট্যাটাস দেখুন"
                subtitle="মোবাইল নম্বর দিয়ে পেমেন্টের অবস্থা এবং BIB নম্বর জানুন।" />
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:py-14">
        <x-ui.card>
            <form method="POST" action="{{ route('status.lookup') }}" class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-ink">মোবাইল নম্বর</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required
                           class="mt-1.5 w-full rounded-xl border {{ $errors->has('phone') ? 'border-red-400' : 'border-line' }} bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                    @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <x-ui.button type="submit" icon="search" class="h-[42px]">খুঁজুন</x-ui.button>
            </form>

            <div id="status-result" class="mt-6 hidden"></div>
        </x-ui.card>

        @if ($registration)
            @php $status = $registration->payment_status; @endphp
            <x-ui.card class="mt-6">
                <div class="flex flex-col items-start justify-between gap-3 border-b border-line pb-4 sm:flex-row sm:items-center">
                    <div class="flex items-center gap-2">
                        <x-ui.icon name="calendar" class="h-4 w-4 text-action shrink-0" />
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-primary/70">ইভেন্ট বছর</p>
                            <p class="font-en text-lg font-bold text-primary">{{ bangla_number($registration->event_year) }}</p>
                        </div>
                    </div>
                    <x-ui.badge :status="$status" />
                </div>

                <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="flex items-start gap-3 rounded-xl bg-soft p-4">
                        <x-ui.icon name="user" class="mt-0.5 h-5 w-5 shrink-0 text-action" />
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-muted">নাম</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ $registration->full_name }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl bg-soft p-4">
                        <x-ui.icon name="flag" class="mt-0.5 h-5 w-5 shrink-0 text-action" />
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-muted">রেস ক্যাটাগরি</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ $registration->raceCategory?->name_bn }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl bg-soft p-4">
                        <x-ui.icon name="credit-card" class="mt-0.5 h-5 w-5 shrink-0 text-action" />
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-muted">রেজিস্ট্রেশন ফি</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ taka($registration->amount) }}</dd>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl bg-soft p-4">
                        <x-ui.icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-action" />
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-muted">জমা দেওয়ার তারিখ</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ bangla_date($registration->created_at) }}</dd>
                        </div>
                    </div>
                </dl>

                @if ($status === 'approved')
                    <div class="mt-6 rounded-2xl border border-action/30 bg-lightgreen p-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-wide text-primary/70">আপনার BIB নম্বর</p>
                        @if ($registration->bib_number)
                            <p class="mt-2 font-en text-4xl font-extrabold tracking-[0.3em] text-primary">{{ $registration->bib_number }}</p>
                            <p class="mt-2 text-xs text-muted">BIB নম্বর আপনার ইমেইলেও পাঠানো হয়েছে।</p>
                        @else
                            <p class="mt-2 text-sm font-semibold text-primary">আপনার পেমেন্ট অনুমোদিত। শীঘ্রই BIB নম্বর ইমেইলে পাঠানো হবে।</p>
                        @endif
                    </div>
                @elseif ($status === 'pending')
                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                        <x-ui.icon name="clock" class="mt-0.5 h-5 w-5 shrink-0" />
                        <p>আপনার পেমেন্ট যাচাই চলছে। সাধারণত ২৪–৪৮ ঘণ্টার মধ্যে অনুমোদন সম্পন্ন হয়। অনুগ্রহ করে অপেক্ষা করুন।</p>
                    </div>
                @else
                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                        <x-ui.icon name="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0" />
                        <div>
                            <p class="font-semibold">আপনার পেমেন্ট বাতিল করা হয়েছে।</p>
                            @if ($registration->rejection_reason)
                                <p class="mt-1">কারণ: {{ $registration->rejection_reason }}</p>
                            @endif
                            <p class="mt-2">সহায়তার জন্য <a href="{{ route('contact') }}" class="font-semibold underline">যোগাযোগ করুন</a>।</p>
                        </div>
                    </div>
                @endif
            </x-ui.card>
        @endif

        <div class="mt-6 rounded-2xl border border-line bg-soft p-5 text-sm text-muted">
            <p class="flex items-start gap-2">
                <x-ui.icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-action" />
                নিবন্ধনের সময় যে মোবাইল নম্বর দিয়েছিলেন সেটি দিয়ে খুঁজুন। তারপরও বিস্তারিত না পেলে আমাদের সাথে যোগাযোগ করুন।
            </p>
        </div>
    </section>

    <script>
        (function () {
            var ICON = {
                user: '<svg class="h-5 w-5 shrink-0 text-action" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
                flag: '<svg class="h-5 w-5 shrink-0 text-action" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>',
                card: '<svg class="h-5 w-5 shrink-0 text-action" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6M3 3h18v18a2 2 0 01-2 2H5a2 2 0 01-2-2V3zM3 7h18"/></svg>',
                clock: '<svg class="h-5 w-5 shrink-0 text-action" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                alert: '<svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
            };

            var form = document.querySelector('form[action*="/status"]');
            var result = document.getElementById('status-result');

            if (!form || !result) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                result.innerHTML = '';
                result.classList.add('hidden');

                var btn = form.querySelector('button[type="submit"]');
                var orig = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = 'অপেক্ষা করুন...';

                var phone = form.querySelector('input[name="phone"]').value;

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ phone: phone })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    // Extract error message from Laravel validation or custom format
                    var errMsg = data.error || data.message || 'দুঃখিত, কিছু সমস্যা হচ্ছে। পরে আবার চেষ্টা করুন।';
                    if (data.errors) {
                        var firstKey = Object.keys(data.errors)[0];
                        errMsg = data.errors[firstKey][0];
                    }

                    if (data.success) {
                        result.innerHTML = [
                            '<div class="rounded-2xl border border-action/30 bg-lightgreen p-5 shadow-sm">',
                            '<div class="flex items-center justify-between gap-3">',
                            '<div>',
                            '<p class="text-xs font-semibold uppercase tracking-wide text-primary/70">ইভেন্ট বছর</p>',
                            '<p class="font-en text-lg font-bold text-primary">' + data.year + '</p>',
                            '</div>',
                            '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-action text-white text-xs font-bold">' + data.statusLabel + '</span>',
                            '</div>',
                            '<dl class="mt-5 grid gap-3 sm:grid-cols-2">',
                            '<div class="flex items-start gap-3 rounded-xl bg-white p-4 shadow-sm border border-line">',
                            ICON.user,
                            '<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">নাম</dt><dd class="mt-0.5 font-semibold text-ink">' + data.name + '</dd></div>',
                            '</div>',
                            '<div class="flex items-start gap-3 rounded-xl bg-white p-4 shadow-sm border border-line">',
                            ICON.flag,
                            '<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">রেস ক্যাটাগরি</dt><dd class="mt-0.5 font-semibold text-ink">' + data.category + '</dd></div>',
                            '</div>',
                            '<div class="flex items-start gap-3 rounded-xl bg-white p-4 shadow-sm border border-line">',
                            ICON.card,
                            '<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">ফি</dt><dd class="mt-0.5 font-semibold text-ink">' + data.amount + '</dd></div>',
                            '</div>',
                            '<div class="flex items-start gap-3 rounded-xl bg-white p-4 shadow-sm border border-line">',
                            ICON.clock,
                            '<div><dt class="text-xs font-semibold uppercase tracking-wide text-muted">তারিখ</dt><dd class="mt-0.5 font-semibold text-ink">' + data.date + '</dd></div>',
                            '</div>',
                            '</dl>',
                            data.bib ? [
                                '<div class="mt-6 rounded-2xl border border-action/30 bg-lightgreen p-5 text-center">',
                                '<p class="text-xs font-semibold uppercase tracking-wide text-primary/70">আপনার BIB নম্বর</p>',
                                '<p class="mt-2 font-en text-4xl font-extrabold tracking-[0.3em] text-primary">' + data.bib + '</p>',
                                '<p class="mt-2 text-xs text-muted">BIB নম্বর আপনার ইমেইলেও পাঠানো হয়েছে।</p>',
                                '</div>'
                            ].join('') : '<div class="mt-6 text-sm text-primary">আপনার পেমেন্ট অনুমোদিত। শীঘ্রই BIB নম্বর ইমেইলে পাঠানো হবে।</div>',
                            '</div>'
                        ].join('');
                    } else {
                        result.innerHTML = [
                            '<div class="rounded-2xl bg-red-50 px-5 py-4 shadow-sm">',
                            '<div class="flex items-center gap-3">',
                            '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-600 text-white">',
                            ICON.alert,
                            '</span>',
                            '<p class="text-sm text-red-800 font-medium">' + errMsg + '</p>',
                            '</div>',
                            '</div>'
                        ].join('');
                    }
                    result.classList.remove('hidden');
                })
                .catch(function () {
                    result.innerHTML = [
                        '<div class="rounded-2xl bg-red-50 px-5 py-4 shadow-sm">',
                        '<div class="flex items-center gap-3">',
                        '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-600 text-white">',
                        ICON.alert,
                        '</span>',
                        '<p class="text-sm text-red-800 font-medium">সার্ভারের সাথে সংযোগের সমস্যা হচ্ছে। পরে আবার চেষ্টা করুন।</p>',
                        '</div>',
                        '</div>'
                    ].join('');
                    result.classList.remove('hidden');
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.innerHTML = orig;
                });
            });
        })();
    </script>
@endsection