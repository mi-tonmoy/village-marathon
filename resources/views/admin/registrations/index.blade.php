@extends('layouts.admin')

@section('title', 'নিবন্ধনসমূহ')
@section('heading', 'নিবন্ধনসমূহ')

@section('content')
    @php
        $query = request()->query();
        $inputClass = 'w-full rounded-xl border border-line bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20';
    @endphp

    <div class="space-y-5">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-ink">সব নিবন্ধন</h2>
                <p class="text-sm text-muted">মোট {{ bangla_number($summary['total']) }}টি · অপেক্ষমাণ {{ bangla_number($summary['pending']) }} · অনুমোদিত {{ bangla_number($summary['approved']) }} · বাতিল {{ bangla_number($summary['rejected']) }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.registrations.export.csv', $query) }}" class="inline-flex items-center gap-2 rounded-xl border border-line bg-white px-3 py-2 text-sm font-semibold text-primary hover:bg-lightgreen">
                    <x-ui.icon name="download" class="h-4 w-4" /> CSV
                </a>
                <a href="{{ route('admin.registrations.export.pdf', $query) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-line bg-white px-3 py-2 text-sm font-semibold text-primary hover:bg-lightgreen">
                    <x-ui.icon name="printer" class="h-4 w-4" /> PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ([
                ['মোট নিবন্ধন', $summary['total'], 'users', 'bg-lightgreen text-primary'],
                ['অপেক্ষমাণ', $summary['pending'], 'clock', 'bg-amber-50 text-amber-700'],
                ['অনুমোদিত', $summary['approved'], 'check-circle', 'bg-lightgreen text-action'],
                ['বাতিল', $summary['rejected'], 'alert-triangle', 'bg-red-50 text-red-700'],
            ] as [$label, $value, $icon, $tone])
                <div class="flex items-center gap-3 rounded-2xl border border-line bg-white p-4 transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $tone }}">
                        <x-ui.icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-xs text-muted">{{ $label }}</p>
                        <p class="text-xl font-bold text-ink">{{ bangla_number($value) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <x-ui.card>
            <form method="GET" action="{{ route('admin.registrations.index') }}" class="grid gap-3 lg:grid-cols-12">
                <div class="lg:col-span-2">
                    <label for="q" class="mb-1 block text-xs font-medium text-muted">অনুসন্ধান</label>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="নাম, মোবাইল, ইমেইল, TrxID, BIB, কোড" class="{{ $inputClass }}">
                </div>
                <div class="lg:col-span-2">
                    <label for="year" class="mb-1 block text-xs font-medium text-muted">বছর</label>
                    <select id="year" name="year" class="{{ $inputClass }}">
                        <option value="">সব বছর</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected((string) $filters['year'] === (string) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label for="status" class="mb-1 block text-xs font-medium text-muted">স্ট্যাটাস</label>
                    <select id="status" name="status" class="{{ $inputClass }}">
                        <option value="">সব</option>
                        <option value="pending" @selected($filters['status'] === 'pending')>অপেক্ষমাণ</option>
                        <option value="approved" @selected($filters['status'] === 'approved')>অনুমোদিত</option>
                        <option value="rejected" @selected($filters['status'] === 'rejected')>বাতিল</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label for="category" class="mb-1 block text-xs font-medium text-muted">ক্যাটাগরি</label>
                    <select id="category" name="category" class="{{ $inputClass }}">
                        <option value="">সব</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $filters['category'] === (string) $category->id)>{{ $category->name_bn }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-1">
                    <label for="from" class="mb-1 block text-xs font-medium text-muted">থেকে</label>
                    <input id="from" name="from" type="date" value="{{ $filters['from'] }}" class="{{ $inputClass }}">
                </div>
                <div class="lg:col-span-1">
                    <label for="to" class="mb-1 block text-xs font-medium text-muted">পর্যন্ত</label>
                    <input id="to" name="to" type="date" value="{{ $filters['to'] }}" class="{{ $inputClass }}">
                </div>
                <div class="lg:col-span-1">
                    <label for="sort" class="mb-1 block text-xs font-medium text-muted">সাজান</label>
                    <select id="sort" name="sort" class="{{ $inputClass }}">
                        <option value="newest" @selected($filters['sort'] === 'newest')>নতুন</option>
                        <option value="oldest" @selected($filters['sort'] === 'oldest')>পুরনো</option>
                        <option value="name" @selected($filters['sort'] === 'name')>নাম</option>
                        <option value="amount_desc" @selected($filters['sort'] === 'amount_desc')>ফি</option>
                    </select>
                </div>
                <div class="lg:col-span-1">
                    <label for="per_page" class="mb-1 block text-xs font-medium text-muted">প্রতি পেজ</label>
                    <select id="per_page" name="per_page" class="{{ $inputClass }}">
                        @foreach ([15, 25, 50, 100] as $size)
                            <option value="{{ $size }}" @selected($filters['per_page'] === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2 lg:col-span-12">
                    <x-ui.button type="submit" size="sm" icon="search">ফিল্টার করুন</x-ui.button>
                    <a href="{{ route('admin.registrations.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-muted hover:bg-soft">রিসেট</a>
                </div>
            </form>
        </x-ui.card>

        <form id="bulk-form" method="POST" action="{{ route('admin.registrations.bulk') }}">
            @csrf
            <div class="flex flex-col gap-2 rounded-2xl border border-line bg-white p-3 sm:flex-row sm:items-center">
                <span class="flex items-center gap-2 text-sm font-medium text-ink">
                    <x-ui.icon name="list" class="h-4 w-4 text-action" /> নির্বাচিতদের জন্য:
                </span>
                <select name="action" class="rounded-xl border border-line bg-white px-3 py-2 text-sm">
                    <option value="approve">পেমেন্ট অনুমোদন</option>
                    <option value="reject">পেমেন্ট বাতিল</option>
                    <option value="send-bib">BIB পাঠান (অনুমোদিত)</option>
                    <option value="delete">মুছে ফেলুন</option>
                </select>
                <input name="rejection_reason" type="text" placeholder="বাতিলের কারণ (বাতিল নির্বাচন করলে)" class="flex-1 rounded-xl border border-line bg-white px-3 py-2 text-sm">
                <button type="submit" onclick="return confirm('নির্বাচিত নিবন্ধনগুলোর উপর এই কার্যক্রম চালাবেন?')"
                        class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-action">প্রয়োগ করুন</button>
                <div class="ml-auto flex gap-2">
                    <button type="button" data-export-csv="{{ route('admin.registrations.export.csv') }}" class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-primary hover:bg-lightgreen">নির্বাচিত CSV</button>
                    <button type="button" data-export-pdf="{{ route('admin.registrations.export.pdf') }}" class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-primary hover:bg-lightgreen">নির্বাচিত PDF</button>
                </div>
            </div>
        </form>

        <x-ui.card :padded="false">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-soft">
                        <tr class="text-left text-xs uppercase tracking-wide text-muted">
                            <th class="w-10 px-4 py-3"></th>
                            <th class="px-4 py-3 font-semibold">কোড</th>
                            <th class="px-4 py-3 font-semibold">নাম</th>
                            <th class="px-4 py-3 font-semibold">যোগাযোগ</th>
                            <th class="px-4 py-3 font-semibold">ক্যাটাগরি</th>
                            <th class="px-4 py-3 font-semibold">ফি</th>
                            <th class="px-4 py-3 font-semibold">স্ট্যাটাস</th>
                            <th class="px-4 py-3 font-semibold">BIB</th>
                            <th class="px-4 py-3 font-semibold">তারিখ</th>
                            <th class="px-4 py-3 text-right font-semibold">কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line bg-white">
                        @forelse ($registrations as $registration)
                            <tr class="hover:bg-soft">
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="ids[]" value="{{ $registration->id }}" form="bulk-form"
                                           class="bulk-checkbox rounded border-line text-action focus:ring-action">
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-en text-xs font-semibold text-primary">{{ $registration->registration_code }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-ink">{{ $registration->full_name }}</p>
                                    <p class="text-xs text-muted">{{ $registration->gender_label }} · {{ $registration->tshirt_size }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-muted">
                                    <p class="font-en">{{ bangla_number($registration->phone) }}</p>
                                    <p class="truncate">{{ $registration->email }}</p>
                                </td>
                                <td class="px-4 py-3 text-muted">{{ $registration->raceCategory?->name_bn }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ taka($registration->amount) }}</td>
                                <td class="px-4 py-3"><x-ui.badge :status="$registration->payment_status" /></td>
                                <td class="px-4 py-3 font-en text-xs font-semibold text-primary">{{ $registration->bib_number ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-muted">{{ bangla_date($registration->created_at) }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.registrations.show', $registration) }}" title="বিস্তারিত"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-lightgreen hover:text-primary">
                                            <x-ui.icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.registrations.edit', $registration) }}" title="সম্পাদনা"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-lightgreen hover:text-primary">
                                            <x-ui.icon name="edit" class="h-4 w-4" />
                                        </a>

                                        @if ($registration->payment_status === 'pending')
                                            <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}">
                                                @csrf
                                                <button type="submit" title="অনুমোদন"
                                                        class="flex h-8 w-8 items-center justify-center rounded-lg text-action hover:bg-lightgreen">
                                                    <x-ui.icon name="check-circle" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif

                                        @if ($registration->payment_status === 'approved')
                                            <form method="POST" action="{{ route('admin.registrations.send-bib', $registration) }}">
                                                @csrf
                                                <button type="submit" title="BIB পাঠান"
                                                        class="flex h-8 w-8 items-center justify-center rounded-lg text-primary hover:bg-lightgreen">
                                                    <x-ui.icon name="send" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.registrations.destroy', $registration) }}"
                                              onsubmit="return confirm('এই নিবন্ধনটি মুছে ফেলবেন?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="মুছুন"
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                                                <x-ui.icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-12 text-center">
                                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-lightgreen text-primary">
                                        <x-ui.icon name="users" class="h-6 w-6" />
                                    </span>
                                    <p class="mt-3 text-sm text-muted">কোনো নিবন্ধন পাওয়া যায়নি।</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($registrations->hasPages())
                <div class="border-t border-line px-4 py-3">
                    {{ $registrations->links() }}
                </div>
            @endif
        </x-ui.card>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const selectedIds = () => Array.from(document.querySelectorAll('.bulk-checkbox:checked')).map((cb) => cb.value);

            const buildUrl = (base) => {
                const ids = selectedIds();
                if (ids.length === 0) {
                    alert('অনুগ্রহ করে অন্তত একটি নিবন্ধন নির্বাচন করুন।');
                    return null;
                }
                const params = new URLSearchParams();
                ids.forEach((id) => params.append('ids[]', id));
                return base + '?' + params.toString();
            };

            document.querySelectorAll('[data-export-csv]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const url = buildUrl(btn.dataset.exportCsv);
                    if (url) window.location.href = url;
                });
            });

            document.querySelectorAll('[data-export-pdf]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const url = buildUrl(btn.dataset.exportPdf);
                    if (url) window.open(url, '_blank');
                });
            });
        })();
    </script>
@endpush