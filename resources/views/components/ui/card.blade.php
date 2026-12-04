@props(['padded' => true])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-white shadow-[0_1px_2px_rgba(16,24,40,0.04)]'.($padded ? ' p-6' : '')]) }}>
    {{ $slot }}
</div>