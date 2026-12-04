<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationStatusRequest;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function index(): View
    {
        return view('site.status', [
            'registration' => null,
        ]);
    }

    public function lookup(RegistrationStatusRequest $request): View|RedirectResponse
    {
        $year = app(\App\Services\SettingService::class)->int('event_year', 2027);

        $registration = Registration::query()
            ->with('raceCategory')
            ->where('phone', $request->validated('phone'))
            ->where('event_year', $year)
            ->orderByDesc('id')
            ->first();

        if (! $registration) {
            return redirect()
                ->route('status')
                ->withInput()
                ->with('error', 'এই মোবাইল নম্বরে '.$year.' সালের কোনো নিবন্ধন পাওয়া যায়নি।');
        }

        return view('site.status', [
            'registration' => $registration,
        ]);
    }
}
