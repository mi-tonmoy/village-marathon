@extends('layouts.admin')

@section('title', 'ড্যাশবোর্ড')
@section('heading', 'ড্যাশবোর্ড')

@section('content')
    @php
        $capacityPercent = $capacity['capacity'] > 0 ? min(100, (int) round($capacity['active'] / $capacity['capacity'] * 100)) : 0;
    @endphp

    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary to-action px-5 py-6 text-white shadow-sm sm:px-6">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-accent/25 blur-2xl"></div>
            <div class="absolute -bottom-12 left-1/3 h-40 w-40 rounded-full bg-white/5 blur-2xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo.png') }}" alt="" class="h-14 w-14 rounded-full bg-white object-contain p-1 shadow-sm">
                    <div>
                        <p class="text-sm text-white/80">স্বাগতম, {{ auth()->user()->name }}</p>
                        <h2 class="text-2xl font-extrabold leading-tight">আজকের সারসংক্ষেপ</h2>
                        <p class="mt-1 text-xs text-white/75">আজ {{ bangla_number($todayCount) }}টি নতুন নিবন্ধন · মোট আদায় {{ taka($collected) }}</p>
                    </div>
                </div>
                <x-ui.button :href="route('admin.registrations.index')" variant="light" size="sm" icon="users">সব নিবন্ধন দেখুন</x-ui.button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stat-card label="মোট নিবন্ধন" :value="bangla_number($total)" icon="users" hint="আজ {{ bangla_number($todayCount) }}টি নতুন" />
            <x-ui.stat-card label="অপেক্ষমাণ পেমেন্ট" :value="bangla_number($pending)" icon="clock" tone="amber" hint="যাচাই প্রয়োজন" />
            <x-ui.stat-card label="অনুমোদিত" :value="bangla_number($approved)" icon="check-circle" hint="পেমেন্ট নিশ্চিত" />
            <x-ui.stat-card label="বাকি স্লট" :value="bangla_number($capacity['remaining'])" icon="ticket" tone="sky" hint="ক্যাপাসিটি {{ bangla_number($capacity['capacity']) }}" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stat-card label="মোট আদায়" :value="taka($collected)" icon="credit-card" tone="accent" hint="অনুমোদিত পেমেন্ট" />
            <x-ui.stat-card label="প্রত্যাশিত আদায়" :value="taka($expected)" icon="trending-up" hint="অপেক্ষমাণ + অনুমোদিত" />
            <x-ui.stat-card label="বাতিল" :value="bangla_number($rejected)" icon="alert-triangle" tone="red" />
            <x-ui.stat-card label="BIB পাঠানো হয়েছে" :value="bangla_number($bibIssued)" icon="hash" tone="green" />
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <x-ui.card class="xl:col-span-2">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-ink">ক্যাপাসিটি</h3>
                        <p class="text-xs text-muted">{{ bangla_number($capacity['active']) }} জন নিবন্ধিত / {{ bangla_number($capacity['capacity']) }} স্লট</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $capacity['can_register'] ? 'bg-lightgreen text-primary' : 'bg-red-50 text-red-700' }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $capacity['is_full'] ? 'ক্যাপাসিটি পূর্ণ' : ($capacity['is_open'] ? 'রেজিস্ট্রেশন চালু' : 'বন্ধ') }}
                    </span>
                </div>
                <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-soft">
                    <div class="h-full rounded-full bg-gradient-to-r from-action to-accent" style="width: {{ $capacityPercent }}%"></div>
                </div>
                <div class="mt-2 flex justify-between text-xs text-muted">
                    <span>{{ $capacityPercent }}% পূর্ণ</span>
                    <span>বাকি {{ bangla_number($capacity['remaining']) }} স্লট</span>
                </div>

                <div class="mt-6 border-t border-line pt-5">
                    <h3 class="text-base font-bold text-ink">গত ১৪ দিনের নিবন্ধন</h3>
                    <div class="mt-4 h-56">
                        <canvas id="timelineChart" aria-label="গত ১৪ দিনের নিবন্ধন চার্ট" role="img"></canvas>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <h3 class="text-base font-bold text-ink">ক্যাটাগরি অনুযায়ী</h3>
                <div class="mt-4 h-48">
                    <canvas id="categoryChart" aria-label="ক্যাটাগরি অনুযায়ী নিবন্ধন" role="img"></canvas>
                </div>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($categoryStats as $stat)
                        <li class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2 text-ink">
                                <span class="h-2.5 w-2.5 rounded-full bg-action"></span>
                                {{ $stat['name'] }}
                            </span>
                            <span class="text-muted">{{ bangla_number($stat['total']) }} জন · {{ taka($stat['revenue']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-ink">সাম্প্রতিক নিবন্ধন</h3>
                <a href="{{ route('admin.registrations.index') }}" class="text-sm font-semibold text-action hover:text-primary">সব দেখুন →</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-muted">
                            <th class="py-2 pr-4 font-semibold">কোড</th>
                            <th class="py-2 pr-4 font-semibold">নাম</th>
                            <th class="py-2 pr-4 font-semibold">ক্যাটাগরি</th>
                            <th class="py-2 pr-4 font-semibold">ফি</th>
                            <th class="py-2 pr-4 font-semibold">স্ট্যাটাস</th>
                            <th class="py-2 pr-4 font-semibold">তারিখ</th>
                            <th class="py-2 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recent as $registration)
                            <tr class="hover:bg-soft">
                                <td class="whitespace-nowrap py-3 pr-4 font-en text-xs font-semibold text-primary">{{ $registration->registration_code }}</td>
                                <td class="py-3 pr-4 font-medium text-ink">{{ $registration->full_name }}</td>
                                <td class="py-3 pr-4 text-muted">{{ $registration->raceCategory?->name_bn }}</td>
                                <td class="whitespace-nowrap py-3 pr-4">{{ taka($registration->amount) }}</td>
                                <td class="py-3 pr-4"><x-ui.badge :status="$registration->payment_status" /></td>
                                <td class="whitespace-nowrap py-3 pr-4 text-xs text-muted">{{ bangla_date($registration->created_at) }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.registrations.show', $registration) }}" class="text-sm font-semibold text-action hover:text-primary">বিস্তারিত</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-muted">এখনো কোনো নিবন্ধন নেই।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') return;

            const timeline = @json($timeline);
            const categories = @json($categoryStats);

            const timelineEl = document.getElementById('timelineChart');
            if (timelineEl) {
                new Chart(timelineEl, {
                    type: 'line',
                    data: {
                        labels: timeline.map((item) => item.label),
                        datasets: [{
                            label: 'নিবন্ধন',
                            data: timeline.map((item) => item.count),
                            borderColor: '#078a45',
                            backgroundColor: 'rgba(7,138,69,0.12)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                            pointBackgroundColor: '#075b35',
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef3ef' } },
                            x: { grid: { display: false } },
                        },
                    },
                });
            }

            const categoryEl = document.getElementById('categoryChart');
            if (categoryEl) {
                new Chart(categoryEl, {
                    type: 'doughnut',
                    data: {
                        labels: categories.map((item) => item.name),
                        datasets: [{
                            data: categories.map((item) => item.total),
                            backgroundColor: ['#075b35', '#078a45', '#79c84a', '#b7e39b'],
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: { legend: { display: false } },
                    },
                });
            }
        })();
    </script>
@endpush