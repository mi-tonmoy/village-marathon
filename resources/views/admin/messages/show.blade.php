@extends('layouts.admin')

@section('title', 'বার্তা')
@section('heading', 'বার্তা')

@section('content')
    <div class="mx-auto max-w-3xl space-y-5">
        <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-primary">
            <x-ui.icon name="arrow-left" class="h-4 w-4" /> সব বার্তা
        </a>

        <x-ui.card>
            <div class="flex flex-col items-start justify-between gap-3 border-b border-line pb-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-ink">{{ $message->subject ?: 'বিষয় নেই' }}</h2>
                    <p class="text-sm text-muted">{{ $message->name }} · {{ bangla_datetime($message->created_at) }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="mailto:{{ $message->email }}" class="inline-flex items-center gap-2 rounded-xl border border-line px-3 py-2 text-sm font-semibold text-primary hover:bg-lightgreen">
                        <x-ui.icon name="mail" class="h-4 w-4" /> উত্তর দিন
                    </a>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('বার্তাটি মুছে ফেলবেন?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                            <x-ui.icon name="trash" class="h-4 w-4" /> মুছুন
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-4 space-y-1 text-sm text-muted">
                <p><span class="font-medium text-ink">ইমেইল:</span> {{ $message->email }}</p>
                @if ($message->phone)
                    <p><span class="font-medium text-ink">মোবাইল:</span> {{ bangla_number($message->phone) }}</p>
                @endif
            </div>

            <div class="mt-4 whitespace-pre-line rounded-xl bg-soft p-4 text-sm leading-relaxed text-ink">{{ $message->message }}</div>
        </x-ui.card>
    </div>
@endsection