<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryImageController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', [
            'images' => GalleryImage::query()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'images.required' => 'কমপক্ষে একটি ছবি নির্বাচন করুন।',
            'images.*.image' => 'শুধুমাত্র বৈধ ছবি আপলোড করুন।',
            'images.*.mimes' => 'ছবির ফরম্যাট JPG, PNG বা WEBP হতে হবে।',
            'images.*.max' => 'প্রতিটি ছবির আকার সর্বোচ্চ ৫ MB হতে হবে।',
        ]);

        $order = (int) (GalleryImage::query()->max('sort_order') ?? 0);

        foreach ($request->file('images') as $file) {
            $order++;

            $path = $file->store('gallery', 'public');
            $title = Str::headline(Str::beforeLast($file->getClientOriginalName(), '.'));

            GalleryImage::create([
                'path' => $path,
                'title' => $title !== '' ? $title : null,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }

        ActivityLogger::log('gallery.uploaded', null, 'গ্যালারিতে ছবি যোগ করা হয়েছে');

        return redirect()->route('admin.gallery.index')->with('success', 'ছবি সফলভাবে আপলোড হয়েছে।');
    }

    public function edit(GalleryImage $image): View
    {
        return view('admin.gallery.edit', [
            'image' => $image,
        ]);
    }

    public function update(Request $request, GalleryImage $image): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'image.image' => 'শুধুমাত্র বৈধ ছবি আপলোড করুন।',
            'image.mimes' => 'ছবির ফরম্যাট JPG, PNG বা WEBP হতে হবে।',
            'image.max' => 'ছবির আকার সর্বোচ্চ ৫ MB হতে হবে।',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($image->path);
            $data['path'] = $request->file('image')->store('gallery', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $image->update($data);

        ActivityLogger::log('gallery.updated', $image, 'গ্যালারির ছবি আপডেট করা হয়েছে');

        return redirect()->route('admin.gallery.index')->with('success', 'ছবি আপডেট হয়েছে।');
    }

    public function destroy(GalleryImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        ActivityLogger::log('gallery.deleted', null, 'গ্যালারির ছবি মুছে ফেলা হয়েছে');

        return redirect()->route('admin.gallery.index')->with('success', 'ছবি মুছে ফেলা হয়েছে।');
    }
}
