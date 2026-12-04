@php
    $eventName = app(\App\Services\SettingService::class)->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    $pageTitle = trim($__env->yieldContent('title'));
@endphp
<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle !== '' ? $pageTitle.' — '.$eventName : $eventName }}</title>
    <meta name="description" content="@yield('meta_description', 'ভিলেজ ম্যারাথন ২০২৭ — গ্রামীণ পথে স্বাস্থ্য, সম্প্রীতি ও সবুজ ভবিষ্যতের জন্য একটি জনসচেতনতামূলক দৌড় প্রতিযোগিতা।')">
    <meta property="og:title" content="{{ $pageTitle !== '' ? $pageTitle : $eventName }}">
    <meta property="og:description" content="@yield('meta_description', 'ভিলেজ ম্যারাথন ২০২৭ — একসাথে দৌড়াই, সুস্থ সমাজ গড়ি।')">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-dvh flex-col bg-white text-ink antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-white">
        মূল কন্টেন্টে যান
    </a>

    <x-site.header />

    @if (! request()->routeIs('register'))
        <x-ui.flash />
    @endif

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-site.footer />

    @stack('scripts')
</body>
</html>