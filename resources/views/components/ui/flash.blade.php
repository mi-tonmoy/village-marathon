@props(['contained' => true])

@if (session('success') || session('error') || session('status') || $errors->any())
    <div class="{{ $contained ? 'mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8' : 'w-full' }}">
        <div class="mt-4 space-y-3 {{ $contained ? '' : 'mb-6' }}">
            @if (session('success'))
                <div class="flex items-center gap-2 rounded-xl bg-lightgreen px-4 py-3 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-action text-white">
                        <x-ui.icon name="check-circle" class="h-4 w-4" />
                    </span>
                    <p class="text-sm font-medium leading-relaxed text-primary">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-center gap-2 rounded-xl bg-red-50 px-4 py-3 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-500 text-white">
                        <x-ui.icon name="alert-triangle" class="h-4 w-4" />
                    </span>
                    <p class="text-sm font-medium leading-relaxed text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            @if (session('status'))
                <div class="flex items-center gap-2 rounded-xl bg-sky-50 px-4 py-3 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-500 text-white">
                        <x-ui.icon name="info" class="h-4 w-4" />
                    </span>
                    <p class="text-sm font-medium leading-relaxed text-sky-800">{{ session('status') }}</p>
                </div>
            @endif

            @if ($errors->any() && ! session('success') && ! session('error'))
                <div class="flex items-center gap-2 rounded-xl bg-red-50 px-4 py-3 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-500 text-white">
                        <x-ui.icon name="alert-triangle" class="h-4 w-4" />
                    </span>
                    <div class="text-sm font-medium leading-relaxed text-red-800">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif
