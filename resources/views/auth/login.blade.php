@php
    $settings = app(\App\Services\SettingService::class);
    $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
@endphp
<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>প্রশাসক লগইন — {{ $eventName }}</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh items-center justify-center bg-soft p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 flex flex-col items-center text-center">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-20 w-20 rounded-full bg-white object-contain shadow-sm ring-1 ring-line">
            <h1 class="mt-3 text-xl font-bold text-primary">{{ $eventName }}</h1>
            <p class="text-sm text-muted">প্রশাসনিক প্যানেল</p>
        </div>

        <div class="rounded-2xl border border-line bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-ink">লগইন করুন</h2>
            <p class="mt-1 text-sm text-muted">শুধুমাত্র অনুমোদিত প্রশাসকদের জন্য।</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-ink">ইমেইল</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="mt-1.5 w-full rounded-xl border border-line bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-ink">পাসওয়ার্ড</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="mt-1.5 w-full rounded-xl border border-line bg-white px-4 py-2.5 text-sm focus:border-action focus:ring-2 focus:ring-action/20">
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="rounded border-line text-action focus:ring-action">
                    আমাকে মনে রাখুন
                </label>

                <x-ui.button type="submit" class="w-full" icon="log-out" iconRight>লগইন</x-ui.button>
            </form>
        </div>

        <p class="mt-5 text-center text-sm text-muted">
            <a href="{{ route('home') }}" class="font-medium text-action hover:text-primary">← ওয়েবসাইটে ফিরুন</a>
        </p>
    </div>
</body>
</html>