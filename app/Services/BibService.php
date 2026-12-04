<?php

namespace App\Services;

use App\Mail\BibIssuedMail;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BibService
{
    /**
     * Assign (or re-send) a BIB number to an approved registration.
     */
    public function assign(Registration $registration, bool $regenerate = false, bool $sendMail = true): Registration
    {
        if ($registration->payment_status !== 'approved') {
            throw ValidationException::withMessages([
                'bib' => 'শুধুমাত্র অনুমোদিত পেমেন্টের জন্য BIB নম্বর পাঠানো যাবে।',
            ]);
        }

        if ($regenerate) {
            $registration->forceFill(['bib_number' => null])->save();
        }

        if (! $registration->bib_number) {
            $registration->forceFill([
                'bib_number' => $this->generateUnique(),
                'bib_sent_at' => now(),
            ])->save();
        } else {
            $registration->forceFill(['bib_sent_at' => now()])->save();
        }

        $registration = $registration->fresh(['raceCategory']);

        if ($sendMail) {
            $this->sendMail($registration);
        }

        return $registration;
    }

    public function sendMail(Registration $registration): void
    {
        if (! $registration->bib_number) {
            return;
        }

        try {
            Mail::to($registration->email)->send(new BibIssuedMail($registration));
        } catch (\Throwable $e) {
            report($e);
            throw new RuntimeException('মেইল পাঠানো সম্ভব হয়নি: '.$e->getMessage());
        }
    }

    private function generateUnique(): string
    {
        for ($attempt = 0; $attempt < 50; $attempt++) {
            $candidate = (string) random_int(10001, 99999);

            $taken = Registration::withTrashed()->where('bib_number', $candidate)->exists();

            if (! $taken) {
                return $candidate;
            }
        }

        throw new RuntimeException('একটি অনন্য BIB নম্বর তৈরি করা সম্ভব হয়নি। আবার চেষ্টা করুন।');
    }
}
