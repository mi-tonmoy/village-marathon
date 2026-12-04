@php
    $settings = app(\App\Services\SettingService::class);
    $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    $current = request()->route()?->getName();
@endphp

<header data-site-header class="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur transition-shadow">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:h-20 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="{{ $eventName }} — হোম">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 object-contain lg:h-12 lg:w-12">
            <span class="leading-tight">
                <span class="block text-base font-bold text-primary lg:text-lg">{{ $eventName }}</span>
                <span class="hidden text-xs font-medium text-muted sm:block">একসাথে দৌড়াই, সুস্থ সমাজ গড়ি</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="প্রধান মেনু">
            @foreach (config('marathon.nav') as $item)
                @php $isActive = $current === $item['route']; @endphp
                <a href="{{ route($item['route']) }}"
                   @if ($isActive) aria-current="page" @endif
                   class="rounded-lg px-3 py-2 text-sm font-medium transition {{ $isActive ? 'bg-lightgreen text-primary' : 'text-ink/80 hover:bg-lightgreen/60 hover:text-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <x-ui.button :href="route('status')" class="ml-3" icon="search">রেজিস্ট্রেশন স্ট্যাটাস</x-ui.button>
        </nav>

        <div class="flex items-center gap-2 lg:hidden">
            <x-ui.button :href="route('register')" size="sm">নিবন্ধন</x-ui.button>
            <button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line text-primary hover:bg-lightgreen">
                <span class="sr-only">মেনু</span>
                <x-ui.icon name="menu" class="h-5 w-5" />
            </button>
        </div>
    </div>

    <div id="mobile-menu" data-mobile-menu class="hidden border-t border-line bg-white lg:hidden">
        <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="মোবাইল মেনু">
            @foreach (config('marathon.nav') as $item)
                @php $isActive = $current === $item['route']; @endphp
                <a href="{{ route($item['route']) }}"
                   @if ($isActive) aria-current="page" @endif
                   class="rounded-lg px-3 py-2.5 text-sm font-medium {{ $isActive ? 'bg-lightgreen text-primary' : 'text-ink/80 hover:bg-lightgreen/60 hover:text-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <x-ui.button :href="route('status')" class="mt-2 w-full" icon="search">রেজিস্ট্রেশন স্ট্যাটাস</x-ui.button>
        </nav>
    </div>
</header>