<?php

namespace App\Services;

use App\Models\RaceCategory;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function __construct(private readonly SettingService $settings) {}

    /**
     * @return array{capacity:int, active:int, remaining:int, is_full:bool, is_open:bool, can_register:bool}
     */
    public function capacity(): array
    {
        $capacity = max(0, $this->settings->int('capacity', 200));
        $year = $this->settings->int('event_year', 2027);
        $active = Registration::query()->active()->where('event_year', $year)->count();
        $isOpen = $this->settings->bool('registration_open', true);
        $isFull = $capacity > 0 && $active >= $capacity;

        return [
            'capacity' => $capacity,
            'active' => $active,
            'remaining' => max(0, $capacity - $active),
            'is_full' => $isFull,
            'is_open' => $isOpen,
            'can_register' => $isOpen && ! $isFull,
        ];
    }

    public function canRegister(): bool
    {
        return $this->capacity()['can_register']
            && RaceCategory::query()->active()->exists();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Registration
    {
        return DB::transaction(function () use ($data) {
            $year = $this->settings->int('event_year', 2027);
            $capacity = $this->settings->int('capacity', 200);
            $active = Registration::query()->active()->where('event_year', $year)->lockForUpdate()->count();

            if (! $this->settings->bool('registration_open', true)) {
                throw ValidationException::withMessages([
                    'registration' => 'রেজিস্ট্রেশন বর্তমানে বন্ধ রয়েছে।',
                ]);
            }

            if ($capacity > 0 && $active >= $capacity) {
                throw ValidationException::withMessages([
                    'registration' => 'দুঃখিত, ইভেন্টের সর্বোচ্চ ক্যাপাসিটি পূর্ণ হয়ে গেছে।',
                ]);
            }

            $category = RaceCategory::query()->active()->find($data['race_category_id']);

            if (! $category) {
                throw ValidationException::withMessages([
                    'race_category_id' => 'অনুগ্রহ করে একটি সক্রিয় রেস ক্যাটাগরি নির্বাচন করুন।',
                ]);
            }

            $data['race_category_id'] = $category->id;
            $data['amount'] = $category->fee;
            $data['payment_status'] = 'pending';
            $data['registration_code'] = $this->nextCode($year);
            $data['event_year'] = $year;

            if (isset($data['payment_screenshot'])) {
                $data['payment_screenshot_path'] = $data['payment_screenshot']->store('payment-screenshots', 'public');
            }

            unset($data['payment_screenshot']);

            // Allow re-registration after soft-delete: force-delete any soft-deleted
            // registration sharing this phone or email in the same year so the DB
            // unique constraint (phone+year / email+year) does not block the insert.
            Registration::withTrashed()
                ->where('event_year', $year)
                ->whereNotNull('deleted_at')
                ->where(function ($q) use ($data) {
                    $q->where('phone', $data['phone'])
                        ->orWhere('email', $data['email']);
                })
                ->forceDelete();

            return Registration::create($data);
        }, 3);
    }

    private function nextCode(int $year): string
    {
        $shortYear = substr((string) $year, -2);
        $sequence = (int) Registration::withTrashed()->where('event_year', $year)->count() + 1;

        do {
            $code = sprintf('VM%s-%04d', $shortYear, $sequence);
            $sequence++;
        } while (Registration::withTrashed()->where('registration_code', $code)->exists());

        return $code;
    }
}
