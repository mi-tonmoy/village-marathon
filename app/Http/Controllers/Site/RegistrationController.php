<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\RaceCategory;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(RegistrationService $registrationService): View
    {
        return view('site.register', [
            'categories' => RaceCategory::query()->active()->get(),
            'capacity' => $registrationService->capacity(),
        ]);
    }

    public function store(StoreRegistrationRequest $request, RegistrationService $registrationService): RedirectResponse
    {
        $registration = $registrationService->create($request->validatedData());

        return redirect()->route('register.success', $registration->registration_code);
    }

    public function success(string $code): View
    {
        $registration = Registration::query()
            ->with('raceCategory')
            ->where('registration_code', $code)
            ->firstOrFail();

        return view('site.register-success', [
            'registration' => $registration,
        ]);
    }
}
