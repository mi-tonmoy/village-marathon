<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationStatusRequest;
use App\Models\Registration;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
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

    public function lookup(RegistrationStatusRequest $request): View|RedirectResponse|JsonResponse
    {
        $year = app(SettingService::class)->int('event_year', 2027);

        $registration = Registration::query()
            ->with('raceCategory')
            ->where('phone', $request->validated('phone'))
            ->where('event_year', $year)
            ->orderByDesc('id')
            ->first();

        if ($request->ajax() || $request->wantsJson()) {
            if (! $registration) {
                return response()->json([
                    'success' => false,
                    'error' => 'এই মোবাইল নম্বরে '.$year.' সালের কোনো নিবন্ধন পাওয়া যায়নি।',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'year' => bangla_number($registration->event_year),
                'code' => $registration->registration_code,
                'status' => $registration->payment_status,
                'statusLabel' => match ($registration->payment_status) {
                    'approved' => 'অনুমোদিত',
                    'pending' => 'যাচাই চলছে',
                    'rejected' => 'বাতিল',
                    default => $registration->payment_status,
                },
                'name' => $registration->full_name,
                'category' => $registration->raceCategory?->name_bn,
                'amount' => taka($registration->amount),
                'date' => bangla_date($registration->created_at),
                'bib' => $registration->bib_number,
            ]);
        }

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
