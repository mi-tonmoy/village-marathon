@extends('layouts.admin')

@section('title', 'সেটিংস')
@section('heading', 'সেটিংস')

@section('content')
    @php
        $inputClass = fn (string $field) => 'mt-1 w-full rounded-xl border '.($errors->has($field) ? 'border-red-400' : 'border-line').' bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20';
        $get = fn (string $key, $default = '') => $settings->get($key, $default);
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-ink">সাইট ও ইভেন্ট সেটিংস</h2>
                <p class="text-sm text-muted">এখানে পরিবর্তন করলে ওয়েবসাইটে সঙ্গে সঙ্গে প্রতিফলিত হবে।</p>
            </div>
            <x-ui.button type="submit" icon="check">সব সংরক্ষণ করুন</x-ui.button>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <x-ui.card>
                <h3 class="text-base font-bold text-ink">ইভেন্ট তথ্য</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="event_name" class="block text-sm font-medium text-ink">ইভেন্টের নাম</label>
                        <input id="event_name" name="event_name" type="text" value="{{ old('event_name', $get('event_name')) }}" required class="{{ $inputClass('event_name') }}">
                        @error('event_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="event_year" class="block text-sm font-medium text-ink">বছর</label>
                        <input id="event_year" name="event_year" type="text" value="{{ old('event_year', $get('event_year', '2027')) }}" required class="{{ $inputClass('event_year') }}">
                        @error('event_year') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="event_date" class="block text-sm font-medium text-ink">তারিখ (প্রদর্শিত)</label>
                        <input id="event_date" name="event_date" type="text" value="{{ old('event_date', $get('event_date')) }}" required class="{{ $inputClass('event_date') }}">
                        @error('event_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="event_date_iso" class="block text-sm font-medium text-ink">তারিখ (কাউন্টডাউন)</label>
                        <input id="event_date_iso" name="event_date_iso" type="date" value="{{ old('event_date_iso', $get('event_date_iso')) }}" class="{{ $inputClass('event_date_iso') }}">
                    </div>
                    <div>
                        <label for="event_venue" class="block text-sm font-medium text-ink">ভেন্যু</label>
                        <input id="event_venue" name="event_venue" type="text" value="{{ old('event_venue', $get('event_venue')) }}" required class="{{ $inputClass('event_venue') }}">
                        @error('event_venue') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="event_route" class="block text-sm font-medium text-ink">রুট</label>
                        <input id="event_route" name="event_route" type="text" value="{{ old('event_route', $get('event_route')) }}" class="{{ $inputClass('event_route') }}">
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h3 class="text-base font-bold text-ink">নিবন্ধন ও ক্যাপাসিটি</h3>
                <div class="mt-4 space-y-4">
                    <label class="flex items-center justify-between gap-3 rounded-xl border border-line p-4">
                        <span>
                            <span class="block text-sm font-semibold text-ink">রেজিস্ট্রেশন চালু</span>
                            <span class="block text-xs text-muted">বন্ধ করলে পাবলিক ফর্মে “রেজিস্ট্রেশন বন্ধ” দেখাবে।</span>
                        </span>
                        <input type="checkbox" name="registration_open" value="1" @checked(old('registration_open', $settings->bool('registration_open', true))) class="h-5 w-5 rounded border-line text-action focus:ring-action">
                    </label>
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-ink">সর্বোচ্চ ক্যাপাসিটি</label>
                        <input id="capacity" name="capacity" type="number" min="0" value="{{ old('capacity', $get('capacity', 200)) }}" required class="{{ $inputClass('capacity') }}">
                        @error('capacity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <p class="mt-1 text-xs text-muted">অপেক্ষমাণ + অনুমোদিত নিবন্ধন মিলিয়ে গণনা হয়।</p>
                    </div>
                    <div>
                        <label for="bkash_number" class="block text-sm font-medium text-ink">বিকাশ নম্বর</label>
                        <input id="bkash_number" name="bkash_number" type="text" value="{{ old('bkash_number', $get('bkash_number')) }}" required class="{{ $inputClass('bkash_number') }}">
                        @error('bkash_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bkash_instructions" class="block text-sm font-medium text-ink">বিকাশ নির্দেশনা</label>
                        <textarea id="bkash_instructions" name="bkash_instructions" rows="3" class="{{ $inputClass('bkash_instructions') }}">{{ old('bkash_instructions', $get('bkash_instructions')) }}</textarea>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h3 class="text-base font-bold text-ink">যোগাযোগ তথ্য</h3>
                <div class="mt-4 space-y-4">
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-ink">ইমেইল</label>
                        <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $get('contact_email')) }}" required class="{{ $inputClass('contact_email') }}">
                        @error('contact_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-ink">ফোন</label>
                        <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $get('contact_phone')) }}" required class="{{ $inputClass('contact_phone') }}">
                    </div>
                    <div>
                        <label for="contact_address" class="block text-sm font-medium text-ink">ঠিকানা</label>
                        <input id="contact_address" name="contact_address" type="text" value="{{ old('contact_address', $get('contact_address')) }}" required class="{{ $inputClass('contact_address') }}">
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h3 class="text-base font-bold text-ink">সামাজিক যোগাযোগমাধ্যম</h3>
                <p class="mt-1 text-xs text-muted">শুধু ব্যবহার করা প্ল্যাটফর্মের লিংক দিন — খালি থাকলে আইকন দেখাবে না।</p>
                <div class="mt-4 space-y-4">
                    @foreach ([
                        'facebook_url' => 'ফেসবুক',
                        'youtube_url' => 'ইউটিউব',
                        'instagram_url' => 'ইনস্টাগ্রাম',
                        'linkedin_url' => 'লিঙ্কডইন',
                    ] as $key => $label)
                        <div>
                            <label for="{{ $key }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
                            <input id="{{ $key }}" name="{{ $key }}" type="url" value="{{ old($key, $get($key)) }}" placeholder="https://" class="{{ $inputClass($key) }}">
                            @error($key) <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <div class="flex justify-end">
            <x-ui.button type="submit" size="lg" icon="check">সব সংরক্ষণ করুন</x-ui.button>
        </div>
    </form>
@endsection