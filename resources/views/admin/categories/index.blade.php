@extends('layouts.admin')

@section('title', 'রেস ক্যাটাগরি')
@section('heading', 'রেস ক্যাটাগরি')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-ink">ক্যাটাগরি ও ফি</h2>
                <p class="text-sm text-muted">সক্রিয় ক্যাটাগরিগুলোই নিবন্ধন ফর্মে দেখা যাবে।</p>
            </div>
            <x-ui.button :href="route('admin.categories.create')" size="sm" icon="plus">নতুন ক্যাটাগরি</x-ui.button>
        </div>

        <x-ui.card :padded="false">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-sm">
                    <thead class="bg-soft">
                        <tr class="text-left text-xs uppercase tracking-wide text-muted">
                            <th class="px-4 py-3 font-semibold">নাম</th>
                            <th class="px-4 py-3 font-semibold">দূরত্ব</th>
                            <th class="px-4 py-3 font-semibold">ফি</th>
                            <th class="px-4 py-3 font-semibold">কোটা</th>
                            <th class="px-4 py-3 font-semibold">নিবন্ধন</th>
                            <th class="px-4 py-3 font-semibold">ক্রম</th>
                            <th class="px-4 py-3 font-semibold">অবস্থা</th>
                            <th class="px-4 py-3 text-right font-semibold">কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line bg-white">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-soft">
                                <td class="px-4 py-3 font-medium text-ink">{{ $category->name_bn }}<span class="ml-1 font-en text-xs text-muted">({{ $category->slug }})</span></td>
                                <td class="px-4 py-3 text-muted">{{ $category->distance_label }}</td>
                                <td class="px-4 py-3 font-semibold text-primary">{{ taka($category->fee) }}</td>
                                <td class="px-4 py-3 text-muted">{{ $category->quota ? bangla_number($category->quota) : '—' }}</td>
                                <td class="px-4 py-3 text-muted">{{ bangla_number($category->registrations_count) }}</td>
                                <td class="px-4 py-3 text-muted">{{ bangla_number($category->sort_order) }}</td>
                                <td class="px-4 py-3">
                                    @if ($category->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-lightgreen px-2.5 py-1 text-xs font-semibold text-primary"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>সক্রিয়</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-soft px-2.5 py-1 text-xs font-semibold text-muted"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>নিষ্ক্রিয়</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.categories.edit', $category) }}" title="সম্পাদনা" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-lightgreen hover:text-primary">
                                            <x-ui.icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('এই ক্যাটাগরি মুছে ফেলবেন? ব্যবহার হয়ে থাকলে নিষ্ক্রিয় হবে।')">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="মুছুন" class="flex h-8 w-8 items-center justify-center rounded-lg text-red-500 hover:bg-red-50">
                                                <x-ui.icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-10 text-center text-muted">কোনো ক্যাটাগরি নেই।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
@endsection