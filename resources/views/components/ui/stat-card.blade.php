@props(['label', 'value', 'icon' => 'activity', 'hint' => null, 'tone' => 'green'])

@php
    $tones = [
        'green' => 'bg-lightgreen text-primary',
        'amber' => 'bg-amber-50 text-amber-700',
        'red' => 'bg-red-50 text-red-700',
        'sky' => 'bg-sky-50 text-sky-700',
        'accent' => 'bg-accent/15 text-primary',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-white p-5 shadow-[0_1px_2px_rgba(16,24,40,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-action/30 hover:shadow-md']) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="text-sm font-medium text-muted">{{ $label }}</span>
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $tones[$tone] ?? $tones['green'] }}">
            <x-ui.icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
    <div class="mt-3 text-2xl font-bold tracking-tight text-ink">{{ $value }}</div>
    @if ($hint)
        <p class="mt-1 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>