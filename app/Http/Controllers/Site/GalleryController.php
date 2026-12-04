<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('site.gallery', [
            'photos' => GalleryImage::query()->active()->get(),
            'videos' => config('marathon.videos', []),
        ]);
    }
}
