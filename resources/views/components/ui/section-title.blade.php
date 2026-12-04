@props(['eyebrow' => null, 'title', 'subtitle' => null, 'align' => 'center'])

<div class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if ($eyebrow)
        <span class="inline-flex items-center gap-2 rounded-full bg-lightgreen px-3 py-1 text-xs font-semibold uppercase tracking-wide text-primary">
            {{ $eyebrow }}
        </span>
    @endif
    <h2 class="mt-3 text-3xl font-extrabold leading-tight text-primary sm:text-4xl">{{ $title }}</h2>
    @if ($subtitle)
        <p class="mt-3 text-base leading-relaxed text-muted">{{ $subtitle }}</p>
    @endif
</div>