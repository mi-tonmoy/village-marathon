@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
    'iconRight' => false,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition duration-200 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50';

    $variants = [
        'primary' => 'bg-action text-white shadow-sm hover:bg-primary',
        'secondary' => 'border border-primary/25 bg-white text-primary hover:bg-lightgreen',
        'ghost' => 'text-primary hover:bg-lightgreen',
        'light' => 'bg-white text-primary shadow-sm hover:bg-lightgreen',
        'danger' => 'bg-red-600 text-white shadow-sm hover:bg-red-700',
        'subtle' => 'bg-lightgreen text-primary hover:bg-accent/30',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $classes = trim($base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && ! $iconRight)
            <x-ui.icon :name="$icon" class="h-4 w-4" />
        @endif
        {{ $slot }}
        @if ($icon && $iconRight)
            <x-ui.icon :name="$icon" class="h-4 w-4" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && ! $iconRight)
            <x-ui.icon :name="$icon" class="h-4 w-4" />
        @endif
        {{ $slot }}
        @if ($icon && $iconRight)
            <x-ui.icon :name="$icon" class="h-4 w-4" />
        @endif
    </button>
@endif