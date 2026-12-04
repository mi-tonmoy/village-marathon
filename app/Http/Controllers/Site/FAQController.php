<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class FAQController extends Controller
{
    public function index(): View
    {
        return view('site.faq', [
            'faqs' => config('marathon.faq', []),
        ]);
    }
}
