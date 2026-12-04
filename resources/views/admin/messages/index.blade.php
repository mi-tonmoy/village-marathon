@extends('layouts.admin')

@section('title', 'বার্তা')
@section('heading', 'বার্তা')

@section('content')
    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-ink">যোগাযোগ বার্তা</h2>
                <p class="text-sm text-muted">মোট {{ bangla_number($messages->total()) }}টি · অপঠিত {{ bangla_number($unreadCount) }}টি</p>
            </div>
        </div>

        <x-ui.card :padded="false">
            <div class="divide-y divide-line">
                @forelse ($messages as $message)
                    <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between {{ $message->is_read ? '' : 'bg-lightgreen/30' }}">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-ink">{{ $message->name }}</p>
                                @unless ($message->is_read)
                                    <span class="rounded-full bg-action px-2 py-0.5 text-[10px] font-bold text-white">নতুন</span>
                                @endunless
                            </div>
                            <p class="truncate text-sm text-muted">{{ $message->subject ?: 'বিষয় নেই' }} — {{ \Illuminate\Support\Str::limit($message->message, 80) }}</p>
                            <p class="mt-1 text-xs text-muted">{{ $message->email }} · {{ bangla_datetime($message->created_at) }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1">
                            <a href="{{ route('admin.messages.show', $message) }}" title="পড়ুন" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-lightgreen hover:text-primary">
                                <x-ui.icon name="eye" class="h-4 w-4" />
                            </a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('বার্তাটি মুছে ফেলবেন?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="মুছুন" class="flex h-8 w-8 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                                    <x-ui.icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-lightgreen text-primary">
                            <x-ui.icon name="message" class="h-6 w-6" />
                        </span>
                        <p class="mt-3 text-sm text-muted">এখনো কোনো বার্তা আসেনি।</p>
                    </div>
                @endforelse
            </div>
            @if ($messages->hasPages())
                <div class="border-t border-line px-4 py-3">{{ $messages->links() }}</div>
            @endif
        </x-ui.card>
    </div>
@endsection