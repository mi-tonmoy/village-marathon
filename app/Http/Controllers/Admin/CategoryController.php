<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RaceCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => RaceCategory::query()
                ->withCount('registrations')
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new RaceCategory(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $category = RaceCategory::create($data);

        ActivityLogger::log('category.created', $category, 'রেস ক্যাটাগরি তৈরি করা হয়েছে', $data);

        return redirect()->route('admin.categories.index')->with('success', 'ক্যাটাগরি তৈরি করা হয়েছে।');
    }

    public function edit(RaceCategory $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, RaceCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        $category->update($data);

        ActivityLogger::log('category.updated', $category, 'রেস ক্যাটাগরি আপডেট করা হয়েছে', $data);

        return redirect()->route('admin.categories.index')->with('success', 'ক্যাটাগরি আপডেট করা হয়েছে।');
    }

    public function destroy(RaceCategory $category): RedirectResponse
    {
        if ($category->registrations()->exists()) {
            $category->update(['is_active' => false]);
            ActivityLogger::log('category.deactivated', $category, 'ব্যবহৃত ক্যাটাগরি নিষ্ক্রিয় করা হয়েছে');

            return redirect()->route('admin.categories.index')
                ->with('success', 'এই ক্যাটাগরি ব্যবহার হয়েছে, তাই মুছে না ফেলে নিষ্ক্রিয় করা হয়েছে।');
        }

        $category->delete();
        ActivityLogger::log('category.deleted', $category, 'রেস ক্যাটাগরি মুছে ফেলা হয়েছে');

        return redirect()->route('admin.categories.index')->with('success', 'ক্যাটাগরি মুছে ফেলা হয়েছে।');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?RaceCategory $category = null): array
    {
        $data = $request->validate([
            'name_bn' => ['required', 'string', 'max:80'],
            'slug' => [
                'nullable', 'string', 'max:80', 'alpha_dash',
                Rule::unique('race_categories', 'slug')->ignore($category?->id),
            ],
            'distance_km' => ['required', 'numeric', 'min:0.5', 'max:100'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name_bn.required' => 'ক্যাটাগরির নাম লিখুন।',
            'distance_km.required' => 'দূরত্ব লিখুন।',
            'fee.required' => 'রেজিস্ট্রেশন ফি লিখুন।',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name_bn']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
