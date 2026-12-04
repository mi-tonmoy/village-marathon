@extends('layouts.admin')

@section('title', 'নিবন্ধন সম্পাদনা')
@section('heading', 'নিবন্ধন সম্পাদনা')

@section('content')
    @php
        $inputClass = fn (string $field) => 'mt-1 w-full rounded-xl border '.($errors->has($field) ? 'border-red-400' : 'border-line').' bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20';
    @endphp

    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.registrations.show', $registration) }}" class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-white text-muted hover:bg-lightgreen hover:text-primary">
                <x-ui.icon name="arrow-left" class="h-5 w-5" />
            </a>
            <div>
                <h2 class="text-xl font-bold text-ink">{{ $registration->full_name }}</h2>
                <p class="font-en text-sm text-muted">{{ $registration->registration_code }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <x-ui.card>
                <h3 class="text-base font-bold text-ink">ব্যক্তিগত তথ্য</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="full_name" class="block text-sm font-medium text-ink">পূর্ণ নাম</label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $registration->full_name) }}" required class="{{ $inputClass('full_name') }}">
                        @error('full_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-ink">মোবাইল</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $registration->phone) }}" required class="{{ $inputClass('phone') }}">
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-ink">ইমেইল</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $registration->email) }}" required class="{{ $inputClass('email') }}">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="gender" class="block text-sm font-medium text-ink">লিঙ্গ</label>
                        <select id="gender" name="gender" class="{{ $inputClass('gender') }}">
                            @foreach (['male' => 'পুরুষ', 'female' => 'মহিলা', 'other' => 'অন্যান্য'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('gender', $registration->gender) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="dob" class="block text-sm font-medium text-ink">জন্মতারিখ</label>
                        <input id="dob" name="dob" type="date" value="{{ old('dob', $registration->dob?->format('Y-m-d')) }}" required class="{{ $inputClass('dob') }}">
                        @error('dob') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="block text-sm font-medium text-ink">ঠিকানা</label>
                        <textarea id="address" name="address" rows="2" required class="{{ $inputClass('address') }}">{{ old('address', $registration->address) }}</textarea>
                        @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    </div>
            </x-ui.card>

            <x-ui.card>
                <h3 class="text-base font-bold text-ink">রেস ও পেমেন্ট</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="race_category_id" class="block text-sm font-medium text-ink">রেস ক্যাটাগরি</label>
                        <select id="race_category_id" name="race_category_id" class="{{ $inputClass('race_category_id') }}">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('race_category_id', $registration->race_category_id) === (string) $category->id)>
                                    {{ $category->name_bn }} ({{ taka($category->fee) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="tshirt_size" class="block text-sm font-medium text-ink">টি-শার্ট সাইজ</label>
                        <select id="tshirt_size" name="tshirt_size" class="{{ $inputClass('tshirt_size') }}">
                            @foreach (config('marathon.tshirt_sizes') as $size)
                                <option value="{{ $size }}" @selected(old('tshirt_size', $registration->tshirt_size) === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium text-ink">ফি (৳)</label>
                        <input id="amount" name="amount" type="number" min="0" value="{{ old('amount', $registration->amount) }}" required class="{{ $inputClass('amount') }}">
                        @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="payment_status" class="block text-sm font-medium text-ink">পেমেন্ট স্ট্যাটাস</label>
                        <select id="payment_status" name="payment_status" class="{{ $inputClass('payment_status') }}">
                            <option value="pending" @selected(old('payment_status', $registration->payment_status) === 'pending')>অপেক্ষমাণ</option>
                            <option value="approved" @selected(old('payment_status', $registration->payment_status) === 'approved')>অনুমোদিত</option>
                            <option value="rejected" @selected(old('payment_status', $registration->payment_status) === 'rejected')>বাতিল</option>
                        </select>
                    </div>
                    <div>
                        <label for="bkash_sender_number" class="block text-sm font-medium text-ink">বিকাশ নম্বর</label>
                        <input id="bkash_sender_number" name="bkash_sender_number" type="text" value="{{ old('bkash_sender_number', $registration->bkash_sender_number) }}" required class="{{ $inputClass('bkash_sender_number') }}">
                        @error('bkash_sender_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bkash_trx_id" class="block text-sm font-medium text-ink">ট্রানজেকশন আইডি</label>
                        <input id="bkash_trx_id" name="bkash_trx_id" type="text" value="{{ old('bkash_trx_id', $registration->bkash_trx_id) }}" required class="{{ $inputClass('bkash_trx_id') }}">
                        @error('bkash_trx_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bib_number" class="block text-sm font-medium text-ink">BIB নম্বর (৫ ডিজিট)</label>
                        <input id="bib_number" name="bib_number" type="text" value="{{ old('bib_number', $registration->bib_number) }}" maxlength="5" class="{{ $inputClass('bib_number') }}">
                        @error('bib_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="payment_note" class="block text-sm font-medium text-ink">পেমেন্ট নোট</label>
                        <input id="payment_note" name="payment_note" type="text" value="{{ old('payment_note', $registration->payment_note) }}" class="{{ $inputClass('payment_note') }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="rejection_reason" class="block text-sm font-medium text-ink">বাতিলের কারণ</label>
                        <input id="rejection_reason" name="rejection_reason" type="text" value="{{ old('rejection_reason', $registration->rejection_reason) }}" class="{{ $inputClass('rejection_reason') }}">
                    </div>
                </div>
                <p class="mt-4 rounded-xl bg-soft p-3 text-xs text-muted">
                    নোট: স্ট্যাটাস “অনুমোদিত” করলে স্বয়ংক্রিয়ভাবে অনুমোদনের তারিখ ও প্রশাসক সংরক্ষিত হবে। BIB নম্বর ম্যানুয়ালি দিলে ইমেইল পাঠাতে হবে না — “BIB পাঠান” বোতাম দিয়ে পাঠাতে হবে।
                </p>
            </x-ui.card>

            <div class="flex flex-wrap items-center gap-3">
                <x-ui.button type="submit" icon="check">সংরক্ষণ করুন</x-ui.button>
                <a href="{{ route('admin.registrations.show', $registration) }}" class="text-sm font-medium text-muted hover:text-primary">বাতিল</a>
            </div>
        </form>
    </div>
@endsection