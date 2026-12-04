<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GalleryImageSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['src' => 'commitment.jpg', 'title' => 'গ্রামীণ পথে পিতা ও পুত্রের দৌড়'],
            ['src' => 'run-3.jpg', 'title' => 'মেঠোপথে তিন দৌড়বিদ'],
            ['src' => 'about.jpg', 'title' => 'মেডেল হাতে এক শিশু প্রতিযোগী'],
            ['src' => 'run-1.jpg', 'title' => 'গ্রামের বাজারে উচ্ছ্বসিত দৌড়বিদ'],
            ['src' => 'run-2.jpg', 'title' => 'কুয়াশায় ভোরের দৌড়'],
            ['src' => 'event-finish.jpg', 'title' => 'ফিনিশ লাইনে দৌড়বিদদের উল্লাস'],
            ['src' => 'run-5.jpg', 'title' => 'গ্রামের পথে দলের দৌড়'],
            ['src' => 'run-4.jpg', 'title' => 'দৌড়ের দিনের স্মৃতি'],
        ];

        Storage::disk('public')->makeDirectory('gallery');

        $order = 0;

        foreach ($items as $item) {
            $order++;

            $target = 'gallery/'.$item['src'];
            $source = public_path('images/'.$item['src']);

            if (! Storage::disk('public')->exists($target) && File::exists($source)) {
                Storage::disk('public')->put($target, File::get($source));
            }

            GalleryImage::firstOrCreate(
                ['path' => $target],
                [
                    'title' => $item['title'],
                    'sort_order' => $order,
                    'is_active' => true,
                ],
            );
        }
    }
}
