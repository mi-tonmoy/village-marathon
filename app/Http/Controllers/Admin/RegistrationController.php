<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\RaceCategory;
use App\Models\Registration;
use App\Services\ActivityLogger;
use App\Services\BibService;
use App\Services\ExportService;
use App\Services\SettingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = $this->filteredQuery($request)
            ->with('raceCategory')
            ->paginate($this->perPage($request))
            ->withQueryString();

        $currentYear = app(SettingService::class)->int('event_year', 2027);

        $years = Registration::query()
            ->select('event_year')
            ->distinct()
            ->orderByDesc('event_year')
            ->pluck('event_year')
            ->map(fn ($year) => (int) $year)
            ->push($currentYear)
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'categories' => RaceCategory::query()->orderBy('sort_order')->get(),
            'filters' => $this->filters($request),
            'summary' => $this->summary($request),
            'years' => $years,
        ]);
    }

    public function show(Registration $registration): View
    {
        $registration->load(['raceCategory', 'approver']);

        $activities = ActivityLog::query()
            ->where('subject_type', Registration::class)
            ->where('subject_id', $registration->id)
            ->latest('id')
            ->limit(20)
            ->get();

        return view('admin.registrations.show', [
            'registration' => $registration,
            'activities' => $activities,
        ]);
    }

    public function edit(Registration $registration): View
    {
        return view('admin.registrations.edit', [
            'registration' => $registration,
            'categories' => RaceCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('registrations', 'phone')->ignore($registration->id)->where('event_year', $registration->event_year)->whereNull('deleted_at')],
            'email' => ['required', 'email', 'max:150', Rule::unique('registrations', 'email')->ignore($registration->id)->where('event_year', $registration->event_year)->whereNull('deleted_at')],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'dob' => ['required', 'date'],
            'nid' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'emergency_name' => ['nullable', 'string', 'max:120'],
            'emergency_phone' => ['nullable', 'regex:/^01[3-9]\d{8}$/'],
            'race_category_id' => ['required', 'exists:race_categories,id'],
            'tshirt_size' => ['required', Rule::in(['S', 'M', 'L', 'XL', 'XXL'])],
            'amount' => ['required', 'integer', 'min:0'],
            'bkash_sender_number' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'bkash_trx_id' => ['required', 'string', 'max:40', Rule::unique('registrations', 'bkash_trx_id')->ignore($registration->id)],
            'payment_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'payment_note' => ['nullable', 'string', 'max:500'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
            'bib_number' => ['nullable', 'digits:5', Rule::unique('registrations', 'bib_number')->ignore($registration->id)],
        ], [
            'payment_status.required' => 'পেমেন্ট স্ট্যাটাস নির্বাচন করুন।',
        ]);

        $original = $registration->only(['payment_status', 'amount', 'race_category_id']);

        if ($data['payment_status'] === 'approved' && $registration->payment_status !== 'approved') {
            $data['approved_by'] = auth()->id();
            $data['approved_at'] = now();
        }

        if ($data['payment_status'] !== 'approved') {
            $data['approved_by'] = null;
            $data['approved_at'] = null;
        }

        $registration->update($data);

        ActivityLogger::log('registration.updated', $registration, 'নিবন্ধন তথ্য সম্পাদনা করা হয়েছে', [
            'before' => $original,
            'after' => $registration->only(array_keys($original)),
        ]);

        return redirect()
            ->route('admin.registrations.show', $registration)
            ->with('success', 'নিবন্ধন সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        ActivityLogger::log('registration.deleted', $registration, 'নিবন্ধন মুছে ফেলা হয়েছে', [
            'code' => $registration->registration_code,
        ]);

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'নিবন্ধন মুছে ফেলা হয়েছে।');
    }

    public function approve(Registration $registration): RedirectResponse
    {
        $registration->forceFill([
            'payment_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => null,
        ])->save();

        ActivityLogger::log('registration.approved', $registration, 'পেমেন্ট অনুমোদন করা হয়েছে');

        return back()->with('success', 'পেমেন্ট অনুমোদন করা হয়েছে। এখন BIB নম্বর পাঠাতে পারবেন।');
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'বাতিলের কারণ লিখুন।',
        ]);

        $registration->forceFill([
            'payment_status' => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'approved_by' => null,
            'approved_at' => null,
        ])->save();

        ActivityLogger::log('registration.rejected', $registration, 'পেমেন্ট বাতিল করা হয়েছে', [
            'reason' => $data['rejection_reason'],
        ]);

        return back()->with('success', 'পেমেন্ট বাতিল করা হয়েছে।');
    }

    public function sendBib(Registration $registration, BibService $bibService): RedirectResponse
    {
        return $this->attemptBib($registration, $bibService, false);
    }

    public function regenerateBib(Registration $registration, BibService $bibService): RedirectResponse
    {
        return $this->attemptBib($registration, $bibService, true);
    }

    public function bulk(Request $request, BibService $bibService): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['approve', 'reject', 'send-bib', 'delete'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ], [
            'ids.required' => 'অনুগ্রহ করে অন্তত একটি নিবন্ধন নির্বাচন করুন।',
        ]);

        if ($data['action'] === 'reject' && empty($data['rejection_reason'])) {
            throw ValidationException::withMessages([
                'rejection_reason' => 'বাল্ক বাতিলের জন্য কারণ লিখুন।',
            ]);
        }

        $registrations = Registration::query()->whereIn('id', $data['ids'])->get();
        $done = 0;
        $skipped = 0;

        foreach ($registrations as $registration) {
            switch ($data['action']) {
                case 'approve':
                    $registration->forceFill([
                        'payment_status' => 'approved',
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                        'rejection_reason' => null,
                    ])->save();
                    $done++;
                    break;

                case 'reject':
                    $registration->forceFill([
                        'payment_status' => 'rejected',
                        'rejection_reason' => $data['rejection_reason'],
                        'approved_by' => null,
                        'approved_at' => null,
                    ])->save();
                    $done++;
                    break;

                case 'send-bib':
                    if ($registration->payment_status !== 'approved') {
                        $skipped++;
                        break;
                    }
                    try {
                        $bibService->assign($registration);
                        $done++;
                    } catch (\Throwable $e) {
                        report($e);
                        $skipped++;
                    }
                    break;

                case 'delete':
                    $registration->delete();
                    $done++;
                    break;
            }
        }

        ActivityLogger::log('registrations.bulk', null, 'বাল্ক কার্যক্রম সম্পন্ন', [
            'action' => $data['action'],
            'done' => $done,
            'skipped' => $skipped,
        ]);

        $label = [
            'approve' => 'অনুমোদন',
            'reject' => 'বাতিল',
            'send-bib' => 'BIB পাঠানো',
            'delete' => 'মুছে ফেলা',
        ][$data['action']];

        $message = bangla_number($done).'টি নিবন্ধনে '.$label.' সম্পন্ন হয়েছে।';
        if ($skipped > 0) {
            $message .= ' '.bangla_number($skipped).'টি বাদ পড়েছে (শুধু অনুমোদিত পেমেন্টে BIB পাঠানো যায়)।';
        }

        return back()->with($done > 0 ? 'success' : 'error', $message);
    }

    public function exportCsv(Request $request, ExportService $exportService): StreamedResponse
    {
        $registrations = $this->filteredQuery($request)
            ->with('raceCategory')
            ->orderBy('id')
            ->get();

        ActivityLogger::log('registrations.export.csv', null, 'CSV এক্সপোর্ট করা হয়েছে', [
            'count' => $registrations->count(),
        ]);

        return $exportService->csv($registrations);
    }

    public function exportPdf(Request $request): View
    {
        $registrations = $this->filteredQuery($request)
            ->with('raceCategory')
            ->orderBy('id')
            ->get();

        $total = $registrations->count();
        $approved = $registrations->where('payment_status', 'approved');
        $collected = $approved->sum('amount');

        ActivityLogger::log('registrations.export.pdf', null, 'PDF রিপোর্ট তৈরি করা হয়েছে', [
            'count' => $total,
        ]);

        return view('pdf.registrations-report', [
            'registrations' => $registrations,
            'filters' => $this->filters($request),
            'total' => $total,
            'approvedCount' => $approved->count(),
            'collected' => $collected,
            'generatedAt' => now(),
        ]);
    }

    private function attemptBib(Registration $registration, BibService $bibService, bool $regenerate): RedirectResponse
    {
        try {
            $bibService->assign($registration, $regenerate);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'BIB পাঠানো সম্ভব হয়নি: '.$e->getMessage());
        }

        ActivityLogger::log(
            $regenerate ? 'registration.bib_regenerated' : 'registration.bib_sent',
            $registration,
            ($regenerate ? 'BIB নম্বর পুনরায় তৈরি ও পাঠানো হয়েছে' : 'BIB নম্বর পাঠানো হয়েছে'),
            ['bib' => $registration->bib_number],
        );

        return back()->with('success', 'BIB নম্বর '.$registration->bib_number.' সফলভাবে ইমেইলে পাঠানো হয়েছে।');
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Registration::query();

        $year = $this->effectiveYear($request);
        if ($year !== 'all') {
            $query->where('event_year', (int) $year);
        }

        if ($request->filled('ids')) {
            $ids = is_array($request->input('ids')) ? $request->input('ids') : explode(',', (string) $request->input('ids'));
            $query->whereIn('id', array_filter($ids, 'is_numeric'));
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('bkash_trx_id', 'like', "%{$search}%")
                    ->orWhere('bib_number', 'like', "%{$search}%")
                    ->orWhere('registration_code', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('status'), ['pending', 'approved', 'rejected'], true)) {
            $query->where('payment_status', $request->input('status'));
        }

        if ($request->filled('category')) {
            $query->where('race_category_id', $request->input('category'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        return match ($request->input('sort')) {
            'oldest' => $query->orderBy('id'),
            'name' => $query->orderBy('full_name'),
            'amount_desc' => $query->orderByDesc('amount'),
            default => $query->latest('id'),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return [
            'q' => $request->input('q'),
            'status' => $request->input('status'),
            'category' => $request->input('category'),
            'from' => $request->input('from'),
            'to' => $request->input('to'),
            'sort' => $request->input('sort', 'newest'),
            'per_page' => $this->perPage($request),
            'year' => $this->effectiveYear($request),
        ];
    }

    private function effectiveYear(Request $request): string
    {
        $year = $request->input('year');

        if ($year === null || $year === '') {
            return (string) app(SettingService::class)->int('event_year', 2027);
        }

        return (string) $year;
    }

    private function perPage(Request $request): int
    {
        $perPage = (int) $request->input('per_page', 15);

        return in_array($perPage, [15, 25, 50, 100], true) ? $perPage : 15;
    }

    /**
     * @return array<string, int>
     */
    private function summary(Request $request): array
    {
        $year = $this->effectiveYear($request);

        $counts = Registration::query()
            ->when($year !== 'all', fn ($query) => $query->where('event_year', (int) $year))
            ->select('payment_status', DB::raw('count(*) as total'))
            ->groupBy('payment_status')
            ->pluck('total', 'payment_status');

        return [
            'total' => (int) $counts->sum(),
            'pending' => (int) ($counts['pending'] ?? 0),
            'approved' => (int) ($counts['approved'] ?? 0),
            'rejected' => (int) ($counts['rejected'] ?? 0),
        ];
    }
}
