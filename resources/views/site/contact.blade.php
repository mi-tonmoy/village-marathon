@extends('layouts.site')

@section('title', 'যোগাযোগ')
@section('meta_description', 'ভিলেজ ম্যারাথন আয়োজকদের সাথে যোগাযোগ করুন — ইমেইল, ফোন ও ঠিকানা।')

@section('content')
    @php
        $settings = app(\App\Services\SettingService::class);
        $contactEmail = $settings->get('contact_email', config('marathon.contact.email'));
        $contactPhone = $settings->get('contact_phone', config('marathon.contact.phone'));
        $contactAddress = $settings->get('contact_address', config('marathon.contact.address'));
    @endphp

    <section class="bg-soft">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <x-ui.section-title eyebrow="যোগাযোগ" title="আমাদের সাথে যোগাযোগ করুন"
                subtitle="যেকোনো প্রশ্ন, পরামর্শ বা সহযোগিতার জন্য আমাদের লিখুন।" />
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-8 lg:grid-cols-[1fr_1.4fr]">
            <div class="space-y-4">
                <div class="reveal flex items-start gap-4 rounded-2xl border border-line bg-white p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-lightgreen text-primary">
                        <x-ui.icon name="map-pin" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">ঠিকানা</p>
                        <p class="mt-1 text-sm text-muted">{{ $contactAddress }}</p>
                    </div>
                </div>
                <div class="reveal flex items-start gap-4 rounded-2xl border border-line bg-white p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-lightgreen text-primary">
                        <x-ui.icon name="mail" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">ইমেইল</p>
                        <a href="mailto:{{ $contactEmail }}" class="mt-1 block text-sm text-action hover:text-primary">{{ $contactEmail }}</a>
                    </div>
                </div>
                <div class="reveal flex items-start gap-4 rounded-2xl border border-line bg-white p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-lightgreen text-primary">
                        <x-ui.icon name="phone" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">ফোন</p>
                        <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="mt-1 block text-sm text-action hover:text-primary">{{ $contactPhone }}</a>
                    </div>
                </div>
                <div class="reveal rounded-2xl bg-primary p-6 text-white">
                    <p class="flex items-center gap-2 text-sm font-semibold text-accent">
                        <x-ui.icon name="clock" class="h-4 w-4" /> যোগাযোগের সময়
                    </p>
                    <p class="mt-2 text-sm text-white/80">প্রতিদিন সকাল ৯টা – রাত ৮টা</p>
                    <p class="mt-4 text-sm text-white/70">রেজিস্ট্রেশন সংক্রান্ত জরুরি সহায়তার জন্য ফোন করুন।</p>
                </div>
            </div>

            <div class="reveal">
                <x-ui.card>
                    <h2 class="text-xl font-bold text-primary">বার্তা পাঠান</h2>
                    <p class="mt-1 text-sm text-muted">নিচের ফর্মটি পূরণ করুন, আমরা শীঘ্রই যোগাযোগ করব।</p>

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                        @csrf
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="block text-sm font-medium text-ink">নাম <span class="text-red-500">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                       class="mt-1.5 w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-line' }} bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-ink">ইমেইল <span class="text-red-500">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                       class="mt-1.5 w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-line' }} bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-ink">মোবাইল নম্বর</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01XXXXXXXXX"
                                       class="mt-1.5 w-full rounded-xl border {{ $errors->has('phone') ? 'border-red-400' : 'border-line' }} bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium text-ink">বিষয়</label>
                                <input id="subject" name="subject" type="text" value="{{ old('subject') }}"
                                       class="mt-1.5 w-full rounded-xl border border-line bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-ink">বার্তা <span class="text-red-500">*</span></label>
                            <textarea id="message" name="message" rows="5" required
                                      class="mt-1.5 w-full rounded-xl border {{ $errors->has('message') ? 'border-red-400' : 'border-line' }} bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <x-ui.button type="submit" icon="send" class="w-full sm:w-auto">বার্তা পাঠান</x-ui.button>
                    </form>

                    <div id="contact-result" class="mt-6 hidden"></div>
                </x-ui.card>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var ICON = {
                check: '<svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
            };

            var form = document.querySelector('form[action*="/contact"]');
            var result = document.getElementById('contact-result');

            if (!form || !result) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                result.innerHTML = '';
                result.classList.add('hidden');

                var btn = form.querySelector('button[type="submit"]');
                var orig = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = 'পাঠানো হচ্ছে...';

                var formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        form.reset();
                        result.innerHTML = [
                            '<div class="rounded-2xl bg-lightgreen p-5 shadow-sm">',
                            '<div class="flex items-center gap-3">',
                            '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-action text-white mt-0.5">',
                            ICON.check,
                            '</span>',
                            '<p class="text-sm text-primary font-medium">' + data.message + '</p>',
                            '</div>',
                            '</div>'
                        ].join('');
                    } else {
                        result.innerHTML = [
                            '<div class="rounded-2xl bg-red-50 p-5 shadow-sm border border-red-200">',
                            '<div class="flex items-center gap-3">',
                            '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-500 text-white mt-0.5">',
                            '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
                            '</span>',
                            '<p class="text-sm text-red-800 font-medium">বার্তা পাঠাতে সমস্যা হচ্ছে। পরে আবার চেষ্টা করুন।</p>',
                            '</div>',
                            '</div>'
                        ].join('');
                    }
                    result.classList.remove('hidden');
                })
                .catch(function () {
                    result.innerHTML = [
                        '<div class="rounded-2xl bg-red-50 p-5 shadow-sm border border-red-200">',
                        '<div class="flex items-start gap-3">',
                        '<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-500 text-white mt-0.5">',
                        '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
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