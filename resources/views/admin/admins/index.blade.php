@extends('layouts.admin')

@section('title', 'প্রশাসক')
@section('heading', 'প্রশাসক')

@section('content')
    @php
        $inputClass = fn (string $field) => 'mt-1 w-full rounded-xl border '.($errors->has($field) ? 'border-red-400' : 'border-line').' bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20';
    @endphp

    <div class="grid gap-5 lg:grid-cols-2">
        <div class="space-y-5">
            <x-ui.card :padded="false">
                <div class="border-b border-line p-4">
                    <h2 class="text-lg font-bold text-ink">প্রশাসক তালিকা</h2>
                    <p class="text-sm text-muted">মোট {{ bangla_number($admins->count()) }} জন</p>
                </div>
                <div class="divide-y divide-line">
                    @foreach ($admins as $admin)
                        <div class="flex items-center justify-between gap-3 p-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-lightgreen text-primary">
                                    <x-ui.icon name="user" class="h-5 w-5" />
                                </span>
                                <div>
                                    <p class="font-semibold text-ink">{{ $admin->name }}
                                        @if ($admin->id === auth()->id())
                                            <span class="ml-1 rounded-full bg-lightgreen px-2 py-0.5 text-[10px] font-bold text-primary">আপনি</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-muted">{{ $admin->email }} @if ($admin->last_login_at) · সর্বশেষ লগইন {{ bangla_datetime($admin->last_login_at) }} @endif</p>
                                </div>
                            </div>
                            @if ($admin->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" onsubmit="return confirm('এই প্রশাসকের অনুমতি প্রত্যাহার করবেন?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">প্রত্যাহার</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <x-ui.card>
            <h2 class="text-lg font-bold text-ink">নতুন প্রশাসক</h2>
            <p class="mt-1 text-sm text-muted">নতুন প্রশাসক অ্যাকাউন্ট তৈরি করুন।</p>
            <form method="POST" action="{{ route('admin.admins.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-ink">নাম</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required class="{{ $inputClass('name') }}">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-ink">ইমেইল</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="{{ $inputClass('email') }}">
                    @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-ink">পাসওয়ার্ড</label>
                    <input id="password" name="password" type="password" required class="{{ $inputClass('password') }}">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-ink">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="{{ $inputClass('password_confirmation') }}">
                </div>
                <x-ui.button type="submit" icon="plus">তৈরি করুন</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection