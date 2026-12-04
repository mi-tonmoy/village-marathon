@extends('layouts.admin')

@section('title', 'নতুন ক্যাটাগরি')
@section('heading', 'নতুন রেস ক্যাটাগরি')

@section('content')
    <div class="mx-auto max-w-2xl space-y-5">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-primary">
            <x-ui.icon name="arrow-left" class="h-4 w-4" /> ফিরে যান
        </a>
        <x-ui.card>
            <h2 class="text-lg font-bold text-ink">ক্যাটাগরি তথ্য</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-4 space-y-4">
                @csrf
                @include('admin.categories._form', ['category' => $category])
                <x-ui.button type="submit" icon="check">সংরক্ষণ করুন</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection