@extends('layouts.admin')

@section('title', 'নিবন্ধন বিস্তারিত')
@section('heading', 'নিবন্ধন বিস্তারিত')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.registrations.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-white text-muted hover:bg-lightgreen hover:text-primary">
                    <x-ui.icon name="arrow-left" class="h-5 w-5" />
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-ink">{{ $registration->full_name }}</h2>
                        <x-ui.badge :status="$registration->payment_status" />
                    </div>
                    <p class="font-en text-sm text-muted">{{ $registration->registration_code }}</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-ui.button :href="route('admin.registrations.edit', $registration)" variant="secondary" size="sm" icon="edit">সম্পাদনা</x-ui.button>
                <form method="POST" action="{{ route('admin.registrations.destroy', $registration) }}" onsubmit="return confirm('এই নিবন্ধনটি মুছে ফেলবেন?')">
                    @csrf @method('DELETE')
                    <x-ui.button type="submit" variant="danger" size="sm" icon="trash">মুছুন</x-ui.button>
                </form>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <x-ui.card>
                    <h3 class="text-base font-bold text-ink">ব্যক্তিগত তথ্য</h3>
                    <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ([
                            'পূর্ণ নাম' => $registration->full_name,
                            'মোবাইল' => bangla_number($registration->phone),
                            'ইমেইল' => $registration->email,
                            'লিঙ্গ' => $registration->gender_label,
                            'জন্মতারিখ' => bangla_date($registration->dob),
                            'ঠিকানা' => $registration->address,
                            'টি-শার্ট সাইজ' => $registration->tshirt_size,
                        ] as $label => $value)
                            <div class="{{ $label === 'ঠিকানা' ? 'sm:col-span-2' : '' }} rounded-xl bg-soft p-3">
                                <dt class="text-xs text-muted">{{ $label }}</dt>
                                <dd class="mt-1 text-sm font-medium text-ink">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </x-ui.card>

                <x-ui.card>
                    <h3 class="text-base font-bold text-ink">কার্যক্রমের ইতিহাস</h3>
                    <ul class="mt-4 space-y-3">
                        @forelse ($activities as $activity)
                            <li class="flex gap-3">
                                <span class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-lightgreen text-primary">
                                    <x-ui.icon name="activity" class="h-3.5 w-3.5" />
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-ink">{{ $activity->description ?? $activity->action }}</p>
                                    <p class="text-xs text-muted">{{ $activity->user?->name ?? 'সিস্টেম' }} · {{ bangla_datetime($activity->created_at) }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="text-sm text-muted">কোনো কার্যক্রমের ইতিহাস নেই।</li>
                        @endforelse
                    </ul>
                </x-ui.card>
            </div>

            <div class="space-y-5">
                <x-ui.card>
                    <h3 class="text-base font-bold text-ink">পেমেন্ট ও রেস</h3>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-muted">রেস ক্যাটাগরি</dt><dd class="font-medium">{{ $registration->raceCategory?->name_bn }}</dd></div>
                        <div class="flex justify-between"><dt class="text-muted">ফি</dt><dd class="font-bold text-primary">{{ taka($registration->amount) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-muted">বিকাশ নম্বর</dt><dd class="font-en">{{ bangla_number($registration->bkash_sender_number) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-muted">TrxID</dt><dd class="font-en font-semibold">{{ $registration->bkash_trx_id }}</dd></div>
                        <div class="flex justify-between"><dt class="text-muted">জমা</dt><dd>{{ bangla_datetime($registration->created_at) }}</dd></div>
                        @if ($registration->approved_at)
                            <div class="flex justify-between"><dt class="text-muted">অনুমোদন</dt><dd>{{ bangla_datetime($registration->approved_at) }}</dd></div>
                        @endif
                        @if ($registration->bib_number)
                            <div class="flex justify-between border-t border-line pt-2"><dt class="text-muted">BIB</dt><dd class="font-en text-lg font-bold text-primary">{{ $registration->bib_number }}</dd></div>
                        @endif
                    </dl>

                    @if ($registration->payment_screenshot_path)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($registration->payment_screenshot_path) }}" target="_blank"
                           class="mt-4 block overflow-hidden rounded-xl border border-line">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($registration->payment_screenshot_path) }}" alt="পেমেন্ট স্ক্রিনশট" class="max-h-64 w-full object-cover">
                        </a>
                    @endif
                </x-ui.card>

                <x-ui.card>
                    <h3 class="text-base font-bold text-ink">কার্যক্রম</h3>
                    <div class="mt-3 space-y-2">
                        @if ($registration->payment_status === 'pending')
                            <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}">
                                @csrf
                                <x-ui.button type="submit" class="w-full" icon="check-circle">পেমেন্ট অনুমোদন করুন</x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('admin.registrations.reject', $registration) }}" class="space-y-2 rounded-xl border border-red-100 bg-red-50/50 p-3">
                                @csrf
                                <label for="rejection_reason" class="block text-xs font-medium text-red-700">বাতিলের কারণ</label>
                                <input id="rejection_reason" name="rejection_reason" type="text" required class="w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm">
                                <x-ui.button type="submit" variant="danger" size="sm" class="w-full" icon="alert-triangle">পেমেন্ট বাতিল করুন</x-ui.button>
                            </form>
                        @endif

                        @if ($registration->payment_status === 'approved')
                            <form method="POST" action="{{ route('admin.registrations.send-bib', $registration) }}">
                                @csrf
                                <x-ui.button type="submit" class="w-full" icon="send">{{ $registration->bib_number ? 'BIB পুনরায় পাঠান' : 'BIB নম্বর পাঠান' }}</x-ui.button>
                            </form>
                            @if ($registration->bib_number)
                                <form method="POST" action="{{ route('admin.registrations.regenerate-bib', $registration) }}" onsubmit="return confirm('নতুন BIB নম্বর তৈরি করে পাঠাবেন?')">
                                    @csrf
                                    <x-ui.button type="submit" variant="secondary" size="sm" class="w-full" icon="refresh">নতুন BIB তৈরি করুন</x-ui.button>
                                </form>
                            @endif
                        @endif

                        @if ($registration->payment_status === 'rejected')
                            <div class="rounded-xl bg-red-50 p-3 text-sm text-red-700">
                                <p class="font-semibold">বাতিল করা হয়েছে</p>
                                <p class="mt-1">{{ $registration->rejection_reason ?: 'কারণ উল্লেখ নেই' }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}">
                                @csrf
                                <x-ui.button type="submit" variant="secondary" size="sm" class="w-full" icon="check-circle">পুনরায় অনুমোদন</x-ui.button>
                            </form>
                        @endif
                    </div>
                </x-ui.card>
            </div>
        </div>
    </div>
@endsection