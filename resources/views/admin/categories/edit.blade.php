@extends('layouts.admin')

@section('title', 'ক্যাটাগরি সম্পাদনা')
@section('heading', 'ক্যাটাগরি সম্পাদনা')

@section('content')
    <div class="mx-auto max-w-2xl space-y-5">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-primary">
            <x-ui.icon name="arrow-left" class="h-4 w-4" /> ফিরে যান
        </a>
        <x-ui.card>
            <h2 class="text-lg font-bold text-ink">{{ $category->name_bn }}</h2>
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                @include('admin.categories._form', ['category' => $category])
                <x-ui.button type="submit" icon="check">আপডেট করুন</x-ui.button>
            </form>
        </x-ui.card>
    </div>
@endsection