<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService
{
    /**
     * @param  Collection<int, Registration>  $registrations
     */
    public function csv($registrations): StreamedResponse
    {
        $filename = 'registrations-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($registrations) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'রেজিস্ট্রেশন কোড', 'নাম', 'মোবাইল', 'ইমেইল', 'লিঙ্গ', 'জন্মতারিখ',
                'রেস ক্যাটাগরি', 'টি-শার্ট', 'ফি (৳)', 'বিকাশ নম্বর', 'ট্রানজেকশন আইডি',
                'পেমেন্ট স্ট্যাটাস', 'BIB নম্বর', 'নিবন্ধনের তারিখ',
            ]);

            foreach ($registrations as $registration) {
                fputcsv($handle, [
                    $registration->registration_code,
                    $registration->full_name,
                    $registration->phone,
                    $registration->email,
                    $registration->gender_label,
                    optional($registration->dob)->format('Y-m-d'),
                    optional($registration->raceCategory)->name_bn,
                    $registration->tshirt_size,
                    $registration->amount,
                    $registration->bkash_sender_number,
                    $registration->bkash_trx_id,
                    $registration->status_label,
                    $registration->bib_number,
                    optional($registration->created_at)->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
