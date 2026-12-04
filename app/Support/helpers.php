<?php

use Illuminate\Support\Carbon;

if (! function_exists('bangla_number')) {
    function bangla_number(string|int|float|null $value): string
    {
        return strtr((string) $value, [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ]);
    }
}

if (! function_exists('bangla_date')) {
    function bangla_date(?DateTimeInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        $months = [
            1 => 'জানুয়ারি', 2 => 'ফেব্রুয়ারি', 3 => 'মার্চ', 4 => 'এপ্রিল',
            5 => 'মে', 6 => 'জুন', 7 => 'জুলাই', 8 => 'আগস্ট', 9 => 'সেপ্টেম্বর',
            10 => 'অক্টোবর', 11 => 'নভেম্বর', 12 => 'ডিসেম্বর',
        ];

        $carbon = Carbon::instance($date);

        return bangla_number($carbon->format('d')).' '.$months[(int) $carbon->format('n')].', '.bangla_number($carbon->format('Y'));
    }
}

if (! function_exists('bangla_datetime')) {
    function bangla_datetime(?DateTimeInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        $carbon = Carbon::instance($date);

        return bangla_date($carbon).' · '.bangla_number($carbon->format('h:i A'));
    }
}

if (! function_exists('taka')) {
    function taka(int|float|string|null $amount): string
    {
        return '৳'.bangla_number(number_format((float) $amount, 0, '.', ','));
    }
}
