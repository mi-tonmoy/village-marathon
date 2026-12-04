<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RaceCategory;
use App\Models\Registration;
use App\Services\RegistrationService;
use App\Services\SettingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(RegistrationService $registrationService, SettingService $settings): View
    {
        $year = $settings->int('event_year', 2027);
        $capacity = $registrationService->capacity();

        $counts = Registration::query()->forYear($year)
            ->selectRaw("sum(case when payment_status = 'pending' then 1 else 0 end) as pending")
            ->selectRaw("sum(case when payment_status = 'approved' then 1 else 0 end) as approved")
            ->selectRaw("sum(case when payment_status = 'rejected' then 1 else 0 end) as rejected")
            ->selectRaw("sum(case when payment_status = 'approved' then amount else 0 end) as collected")
            ->selectRaw("sum(case when payment_status in ('pending','approved') then amount else 0 end) as expected")
            ->first();

        $categoryStats = RaceCategory::query()
            ->orderBy('sort_order')
            ->get()
            ->map(function (RaceCategory $category) use ($year) {
                $query = $category->registrations()->forYear($year);

                return [
                    'name' => $category->name_bn,
                    'distance' => $category->distance_label,
                    'total' => (clone $query)->count(),
                    'approved' => (clone $query)->where('payment_status', 'approved')->count(),
                    'revenue' => (int) (clone $query)->where('payment_status', 'approved')->sum('amount'),
                ];
            });

        $timeline = [];
        $start = now()->subDays(13)->startOfDay();
        $grouped = Registration::query()->forYear($year)
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn (Registration $registration) => $registration->created_at->format('Y-m-d'))
            ->map->count();

        for ($i = 0; $i < 14; $i++) {
            $date = $start->copy()->addDays($i);
            $timeline[] = [
                'label' => bangla_number($date->format('d/m')),
                'count' => (int) ($grouped[$date->format('Y-m-d')] ?? 0),
            ];
        }

        return view('admin.dashboard', [
            'capacity' => $capacity,
            'total' => (int) ($counts->pending + $counts->approved + $counts->rejected),
            'pending' => (int) $counts->pending,
            'approved' => (int) $counts->approved,
            'rejected' => (int) $counts->rejected,
            'collected' => (int) $counts->collected,
            'expected' => (int) $counts->expected,
            'bibIssued' => Registration::query()->forYear($year)->whereNotNull('bib_number')->count(),
            'todayCount' => Registration::query()->forYear($year)->whereDate('created_at', today())->count(),
            'categoryStats' => $categoryStats,
            'timeline' => $timeline,
            'recent' => Registration::query()->forYear($year)->with('raceCategory')->latest('id')->limit(8)->get(),
            'settings' => $settings,
        ]);
    }
}
