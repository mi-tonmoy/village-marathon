<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\RaceCategory;
use App\Services\RegistrationService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(RegistrationService $registrationService): View
    {
        return view('site.home', [
            'categories' => RaceCategory::query()->active()->get(),
            'capacity' => $registrationService->capacity(),
        ]);
    }
}
