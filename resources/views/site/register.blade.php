@extends('layouts.site')

@section('title', 'নিবন্ধন')
@section('meta_description', 'ভিলেজ ম্যারাথন ২০২৭-এ নিবন্ধন করুন — রেস ক্যাটাগরি নির্বাচন করে বিকাশে ফি পরিশোধ করুন।')

@section('content')
    @php
        $settings = app(\App\Services\SettingService::class);
        $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
        $eventDate = $settings->get('event_date', '১ মার্চ, ২০২৭');
        $venue = $settings->get('event_venue', 'কুয়াদা বাজার, মনিরামপুর, যশোর');
        $eventRoute = $settings->get('event_route');
        $bkashNumber = $settings->get('bkash_number', '01916006886');
        $bkashInstructions = $settings->get('bkash_instructions');
        $inputClass = fn (string $field) => 'mt-1.5 w-full rounded-xl border '.($errors->has($field) ? 'border-red-400' : 'border-line').' bg-white px-4 py-2.5 text-sm text-ink focus:border-action focus:ring-2 focus:ring-action/20';
    @endphp

    <section class="relative overflow-hidden">
        <img src="{{ asset('images/register-group.jpg') }}" alt="ভিলেজ ম্যারাথনে অংশগ্রহণকারীরা" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/55"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold ring-1 ring-white/20 backdrop-blur">
                <x-ui.icon name="flag" class="h-4 w-4 text-accent" /> নিবন্ধন
            </span>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">{{ $eventName }} — নিবন্ধন</h1>
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-white/80">
                ফর্মটি পূরণ করে বিকাশে ফি পরিশোধ করুন। আমাদের কর্মকর্তারা পেমেন্ট যাচাই করে অনুমোদনের পর BIB নম্বর ইমেইলে পাঠাবেন।
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        @if (! $capacity['can_register'])
            <div class="mx-auto max-w-2xl">
                <x-ui.card class="text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                        <x-ui.icon name="alert-triangle" class="h-8 w-8" />
                    </span>
                    <h2 class="mt-5 text-2xl font-bold text-primary">
                        {{ $capacity['is_full'] ? 'ক্যাপাসিটি পূর্ণ — রেজিস্ট্রেশন বন্ধ' : 'রেজিস্ট্রেশন সাময়িকভাবে বন্ধ' }}
                    </h2>
                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                        @if ($capacity['is_full'])
                            দুঃখিত, ইভেন্টের সর্বোচ্চ {{ bangla_number($capacity['capacity']) }} জন অংশগ্রহণকারীর ক্যাপাসিটি পূর্ণ হয়ে গেছে। পরবর্তী আয়োজনের জন্য আমাদের সাথে থাকুন।
                        @else
                            রেজিস্ট্রেশন বর্তমানে সাময়িকভাবে বন্ধ রয়েছে। অনুগ্রহ করে পরে আবার চেষ্টা করুন।
                        @endif
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <x-ui.button :href="route('status')" variant="secondary" icon="search">রেজিস্ট্রেশন স্ট্যাটাস</x-ui.button>
                        <x-ui.button :href="route('contact')" variant="ghost" icon="message">যোগাযোগ করুন</x-ui.button>
                    </div>
                </x-ui.card>
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-[1.7fr_1fr] lg:items-start">
                <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <x-ui.card>
                        <div class="flex items-center gap-3 border-b border-line pb-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-lightgreen text-primary">
                                <x-ui.icon name="user" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-ink">ব্যক্তিগত তথ্য</h2>
                                <p class="text-xs text-muted">আপনার সঠিক তথ্য দিন</p>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="full_name" class="block text-sm font-medium text-ink">পূর্ণ নাম <span class="text-red-500">*</span></label>
                                <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required class="{{ $inputClass('full_name') }}">
                                @error('full_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-ink">মোবাইল নম্বর <span class="text-red-500">*</span></label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required class="{{ $inputClass('phone') }}">
                                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-ink">ইমেইল <span class="text-red-500">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="{{ $inputClass('email') }}">
                                <p class="mt-1 text-xs text-muted">BIB নম্বর এই ইমেইলে পাঠানো হবে।</p>
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="dob" class="block text-sm font-medium text-ink">জন্মতারিখ <span class="text-red-500">*</span></label>
                                <input id="dob" name="dob" type="date" value="{{ old('dob') }}" max="{{ now()->subYears(5)->format('Y-m-d') }}" required class="{{ $inputClass('dob') }}">
                                @error('dob') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <span class="block text-sm font-medium text-ink">লিঙ্গ <span class="text-red-500">*</span></span>
                                <div class="mt-2 flex flex-wrap gap-4">
                                    @foreach (['male' => 'পুরুষ', 'female' => 'মহিলা', 'other' => 'অন্যান্য'] as $value => $label)
                                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-white px-4 py-2 text-sm has-[:checked]:border-action has-[:checked]:bg-lightgreen">
                                            <input type="radio" name="gender" value="{{ $value }}" @checked(old('gender', 'male') === $value) class="text-action focus:ring-action">
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                                @error('gender') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address" class="block text-sm font-medium text-ink">ঠিকানা <span class="text-red-500">*</span></label>
                                <textarea id="address" name="address" rows="2" required class="{{ $inputClass('address') }}">{{ old('address') }}</textarea>
                                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </x-ui.card>

                    <x-ui.card>
                        <div class="flex items-center gap-3 border-b border-line pb-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-lightgreen text-primary">
                                <x-ui.icon name="flag" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-ink">রেস তথ্য</h2>
                                <p class="text-xs text-muted">আপনার ক্যাটাগরি ও টি-শার্ট সাইজ</p>
                            </div>
                        </div>
                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="race_category_id" class="block text-sm font-medium text-ink">রেস ক্যাটাগরি <span class="text-red-500">*</span></label>
                                <select id="race_category_id" name="race_category_id" required class="{{ $inputClass('race_category_id') }}">
                                    <option value="" disabled @selected(! old('race_category_id'))>ক্যাটাগরি নির্বাচন করুন</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" data-fee="{{ $category->fee }}" data-name="{{ $category->name_bn }}"
                                            @selected((string) old('race_category_id') === (string) $category->id)>
                                            {{ $category->name_bn }} — {{ taka($category->fee) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('race_category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="tshirt_size" class="block text-sm font-medium text-ink">টি-শার্ট সাইজ <span class="text-red-500">*</span></label>
                                <select id="tshirt_size" name="tshirt_size" required class="{{ $inputClass('tshirt_size') }}">
                                    <option value="" disabled @selected(! old('tshirt_size'))>সাইজ নির্বাচন করুন</option>
                                    @foreach (config('marathon.tshirt_sizes') as $size)
                                        <option value="{{ $size }}" @selected(old('tshirt_size') === $size)>{{ $size }}</option>
                                    @endforeach
                                </select>
                                @error('tshirt_size') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </x-ui.card>

                    <x-ui.card>
                        <div class="flex items-center gap-3 border-b border-line pb-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-lightgreen text-primary">
                                <x-ui.icon name="credit-card" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-ink">বিকাশ পেমেন্ট</h2>
                                <p class="text-xs text-muted">ফি পরিশোধের তথ্য দিন</p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl bg-lightgreen p-4 text-sm text-primary">
                            <p class="font-semibold">বিকাশ নম্বর: <span class="font-en">{{ $bkashNumber }}</span> (সেন্ড মানি)</p>
                            @if ($bkashInstructions)
                                <p class="mt-1 text-primary/80">{{ $bkashInstructions }}</p>
                            @endif
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="bkash_sender_number" class="block text-sm font-medium text-ink">প্রেরকের বিকাশ নম্বর <span class="text-red-500">*</span></label>
                                <input id="bkash_sender_number" name="bkash_sender_number" type="tel" value="{{ old('bkash_sender_number') }}" placeholder="01XXXXXXXXX" required class="{{ $inputClass('bkash_sender_number') }}">
                                @error('bkash_sender_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="bkash_trx_id" class="block text-sm font-medium text-ink">ট্রানজেকশন আইডি (TrxID) <span class="text-red-500">*</span></label>
                                <input id="bkash_trx_id" name="bkash_trx_id" type="text" value="{{ old('bkash_trx_id') }}" required class="{{ $inputClass('bkash_trx_id') }}">
                                @error('bkash_trx_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="payment_screenshot" class="block text-sm font-medium text-ink">পেমেন্ট স্ক্রিনশট (ঐচ্ছিক)</label>
                                <input id="payment_screenshot" name="payment_screenshot" type="file" accept="image/*" class="mt-1.5 w-full rounded-xl border border-line bg-white px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-lightgreen file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-primary">
                                <p class="mt-1 text-xs text-muted">JPG/PNG/WEBP, সর্বোচ্চ ৪ MB।</p>
                                @error('payment_screenshot') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </x-ui.card>

                    <div class="rounded-2xl border border-line bg-white p-6">
                        <label class="flex items-start gap-3 text-sm text-ink">
                            <input type="checkbox" name="consent" value="1" @checked(old('consent')) required class="mt-0.5 rounded border-line text-action focus:ring-action">
                            <span>আমি নিশ্চিত করছি যে প্রদত্ত তথ্য সঠিক, এবং আমি ইভেন্টের শর্তাবলি ও নিয়মাবলি মেনে নিচ্ছি।</span>
                        </label>
                        @error('consent') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror

                        <x-ui.button type="submit" size="lg" class="mt-5 w-full" icon="check-circle">নিবন্ধন জমা দিন</x-ui.button>
                        <p class="mt-3 text-center text-xs text-muted">জমা দেওয়ার পর আপনি একটি রেজিস্ট্রেশন কোড পাবেন।</p>
                    </div>
                </form>

                <aside class="space-y-4 lg:sticky lg:top-24">
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary to-action p-6 text-white shadow-md">
                        <div class="pointer-events-none absolute -right-10 -top-12 h-32 w-32 rounded-full bg-accent/20 blur-2xl"></div>
                        <div class="relative">
                            <h3 class="text-lg font-bold text-white">নিবন্ধনের সারসংক্ষেপ</h3>
                            <dl class="mt-4 space-y-3 text-sm">
                                <div class="flex items-center justify-between">
                                    <dt class="text-white/70">ক্যাটাগরি</dt>
                                    <dd id="summary-category" class="font-semibold text-white">নির্বাচন করুন</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-white/70">রেজিস্ট্রেশন ফি</dt>
                                    <dd id="summary-fee" class="font-bold text-accent">{{ taka(0) }}</dd>
                                </div>
                                <div class="flex items-center justify-between border-t border-white/15 pt-3">
                                    <dt class="text-white/70">ইভেন্ট তারিখ</dt>
                                    <dd class="font-medium text-white">{{ $eventDate }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-white/70">ভেন্যু</dt>
                                    <dd class="text-right font-medium text-white">{{ $venue }}</dd>
                                </div>
                                @if ($eventRoute)
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="shrink-0 text-white/70">রুট</dt>
                                        <dd class="text-right font-medium text-white">{{ $eventRoute }}</dd>
                                    </div>
                                @endif
                            </dl>
                            <div class="mt-5 flex items-center gap-2 rounded-xl bg-white/15 px-4 py-3 text-xs text-white ring-1 ring-white/20">
                                <x-ui.icon name="users" class="h-4 w-4 shrink-0" />
                                আরও {{ bangla_number($capacity['remaining']) }}টি স্লট বাকি
                            </div>
                        </div>
                    </div>

                    <x-ui.card>
                        <h3 class="flex items-center gap-2 text-sm font-bold text-primary">
                            <x-ui.icon name="alert" class="h-4 w-4" /> গুরুত্বপূর্ণ
                        </h3>
                        <ul class="mt-3 space-y-2 text-xs leading-relaxed text-muted">
                            <li class="flex gap-2"><x-ui.icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-action" /> শুধুমাত্র বিকাশ (bKash) সেন্ড মানি গ্রহণযোগ্য।</li>
                            <li class="flex gap-2"><x-ui.icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-action" /> সঠিক ট্রানজেকশন আইডি দিন, এটি যাচাই করা হবে।</li>
                            <li class="flex gap-2"><x-ui.icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-action" /> পেমেন্ট অনুমোদনের পর ইমেইলে BIB নম্বর পাবেন।</li>
                            <li class="flex gap-2"><x-ui.icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-action" /> একই মোবাইল/ইমেইল/TrxID দিয়ে দুবার নিবন্ধন করা যাবে না।</li>
                        </ul>
                    </x-ui.card>

                    <x-ui.button :href="route('status')" variant="ghost" class="w-full" icon="search">আগে নিবন্ধন করেছেন? স্ট্যাটাস দেখুন</x-ui.button>
                </aside>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('race_category_id');
            const fee = document.getElementById('summary-fee');
            const category = document.getElementById('summary-category');

            if (!select) return;

            const toBn = (s) => String(s).replace(/\d/g, (d) => '০১২৩৪৫৬৭৮৯'[Number(d)]);
            const formatTaka = (n) => '৳' + toBn(Number(n).toLocaleString('en-US'));

            const update = () => {
                const option = select.options[select.selectedIndex];
                if (option && option.dataset.fee) {
                    fee.textContent = formatTaka(option.dataset.fee);
                    category.textContent = option.dataset.name;
                } else {
                    fee.textContent = '৳০';
                    category.textContent = 'নির্বাচন করুন';
                }
            };

            select.addEventListener('change', update);
            update();
        });
    </script>
@endpush