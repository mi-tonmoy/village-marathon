@php
    $settings = app(\App\Services\SettingService::class);
    $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    $unreadMessages = \App\Models\ContactMessage::query()->unread()->count();
    $navItems = [
        ['route' => 'admin.dashboard', 'label' => 'ড্যাশবোর্ড', 'icon' => 'grid'],
        ['route' => 'admin.registrations.index', 'label' => 'নিবন্ধনসমূহ', 'icon' => 'users'],
        ['route' => 'admin.categories.index', 'label' => 'রেস ক্যাটাগরি', 'icon' => 'flag'],
        ['route' => 'admin.gallery.index', 'label' => 'গ্যালারি', 'icon' => 'eye'],
        ['route' => 'admin.settings.edit', 'label' => 'সেটিংস', 'icon' => 'settings'],
        ['route' => 'admin.messages.index', 'label' => 'বার্তা', 'icon' => 'message', 'badge' => $unreadMessages],
        ['route' => 'admin.admins.index', 'label' => 'প্রশাসক', 'icon' => 'shield'],
    ];
    $activeRoute = request()->route()?->getName();
@endphp
<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ড্যাশবোর্ড') — {{ $eventName }} প্রশাসন</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-dvh bg-soft text-ink antialiased">
    <div class="lg:flex">
        <aside class="hidden w-64 shrink-0 flex-col border-r border-line bg-white lg:flex">
            <div class="flex h-20 items-center gap-3 border-b border-line px-5">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-10 object-contain">
                <div class="leading-tight">
                    <p class="text-sm font-bold text-primary">{{ $eventName }}</p>
                    <p class="text-xs text-muted">প্রশাসনিক প্যানেল</p>
                </div>
            </div>
            <nav class="flex-1 space-y-1 p-3" aria-label="প্রশাসনিক মেনু">
                @foreach ($navItems as $item)
                    @php
                        $isActive = $activeRoute === $item['route'] || str_starts_with((string) $activeRoute, str_replace('.index', '', $item['route']).'.');
                    @endphp
                    <a href="{{ route($item['route']) }}"
                       @if ($isActive) aria-current="page" @endif
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-lightgreen text-primary' : 'text-ink/75 hover:bg-soft hover:text-primary' }}">
                        <x-ui.icon :name="$item['icon']" class="h-5 w-5" />
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="rounded-full bg-action px-2 py-0.5 text-xs font-bold text-white">{{ bangla_number($item['badge']) }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-line p-3">
                <div class="rounded-xl bg-soft px-3 py-2.5">
                    <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">
                        <x-ui.icon name="log-out" class="h-4 w-4" />
                        লগআউট
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-dvh flex-1 flex-col">
            <header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur">
                <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:h-20 lg:px-8">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="h-9 w-9 object-contain lg:hidden">
                        <div>
                            <p class="text-xs text-muted">ভিলেজ ম্যারাথন প্রশাসন</p>
                            <h1 class="text-base font-bold text-primary lg:text-lg">@yield('heading', 'ড্যাশবোর্ড')</h1>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('home') }}" target="_blank" rel="noopener"
                           class="hidden items-center gap-2 rounded-xl border border-line px-3 py-2 text-sm font-medium text-primary transition hover:bg-lightgreen sm:flex">
                            <x-ui.icon name="external-link" class="h-4 w-4" />
                            ওয়েবসাইট দেখুন
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                <x-ui.icon name="log-out" class="h-4 w-4" />
                                <span class="hidden sm:inline">লগআউট</span>
                            </button>
                        </form>
                    </div>
                </div>
                <nav class="flex gap-1 overflow-x-auto border-t border-line px-3 py-2 lg:hidden" aria-label="প্রশাসনিক মেনু">
                    @foreach ($navItems as $item)
                        @php $isActive = $activeRoute === $item['route']; @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex shrink-0 items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium {{ $isActive ? 'bg-lightgreen text-primary' : 'text-ink/75 hover:bg-soft' }}">
                            <x-ui.icon :name="$item['icon']" class="h-4 w-4" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <x-ui.flash :contained="false" />
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>