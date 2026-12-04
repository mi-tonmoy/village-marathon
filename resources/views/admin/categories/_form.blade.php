@php
    $inputClass = fn (string $field) => 'mt-1 w-full rounded-xl border '.($errors->has($field) ? 'border-red-400' : 'border-line').' bg-white px-3 py-2 text-sm focus:border-action focus:ring-2 focus:ring-action/20';
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="name_bn" class="block text-sm font-medium text-ink">ক্যাটাগরির নাম (বাংলা)</label>
        <input id="name_bn" name="name_bn" type="text" value="{{ old('name_bn', $category->name_bn) }}" required class="{{ $inputClass('name_bn') }}">
        @error('name_bn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium text-ink">স্লাগ (ঐচ্ছিক)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" placeholder="5km" class="{{ $inputClass('slug') }}">
        @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="distance_km" class="block text-sm font-medium text-ink">দূরত্ব (কিমি)</label>
        <input id="distance_km" name="distance_km" type="number" step="0.01" min="0.5" value="{{ old('distance_km', $category->distance_km) }}" required class="{{ $inputClass('distance_km') }}">
        @error('distance_km') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="fee" class="block text-sm font-medium text-ink">রেজিস্ট্রেশন ফি (৳)</label>
        <input id="fee" name="fee" type="number" min="0" value="{{ old('fee', $category->fee) }}" required class="{{ $inputClass('fee') }}">
        @error('fee') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="quota" class="block text-sm font-medium text-ink">কোটা (ঐচ্ছিক)</label>
        <input id="quota" name="quota" type="number" min="0" value="{{ old('quota', $category->quota) }}" class="{{ $inputClass('quota') }}">
        @error('quota') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="sort_order" class="block text-sm font-medium text-ink">ক্রম</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order) }}" class="{{ $inputClass('sort_order') }}">
    </div>
    <div class="sm:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="rounded border-line text-action focus:ring-action">
            সক্রিয় (নিবন্ধন ফর্মে দেখানো হবে)
        </label>
    </div>
</div>