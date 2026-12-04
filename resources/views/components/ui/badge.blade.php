@props(['status' => 'pending'])

@php
    $map = [
        'approved' => ['bg-lightgreen text-primary', 'অনুমোদিত'],
        'rejected' => ['bg-red-50 text-red-700', 'বাতিল'],
        'pending' => ['bg-amber-50 text-amber-700', 'অপেক্ষমাণ'],
        'info' => ['bg-sky-50 text-sky-700', 'তথ্য'],
        'neutral' => ['bg-soft text-muted', '—'],
    ];

    [$tone, $label] = $map[$status] ?? $map['neutral'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold '.$tone]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $slot->isEmpty() ? $label : $slot }}
</span>