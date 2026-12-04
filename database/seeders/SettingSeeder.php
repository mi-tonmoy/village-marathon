<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'event_name' => 'ভিলেজ ম্যারাথন ২০২৭',
            'event_year' => '2027',
            'event_date' => '১ মার্চ, ২০২৭',
            'event_date_iso' => '2027-03-01',
            'event_venue' => 'কুয়াদা বাজার, মনিরামপুর, যশোর',
            'event_route' => 'গ্রামীণ মেঠোপথ (রুট পরিকল্পনা চলছে)',
            'registration_open' => '1',
            'capacity' => '200',
            'bkash_number' => '01916006886',
            'bkash_instructions' => 'বিকাশ অ্যাপ থেকে "সেন্ড মানি" করে রেজিস্ট্রেশন ফি পরিশোধ করুন। পেমেন্টের পর প্রেরকের নম্বর ও ট্রানজেকশন আইডি (TrxID) নিচের ফর্মে দিন।',
            'contact_email' => 'contact@villagemarathon.org',
            'contact_phone' => '+৮৮০ ১৯১৬ ০০৬ ৮৮৬',
            'contact_address' => 'কুয়াদা বাজার, মনিরামপুর, যশোর, বাংলাদেশ।',
            'facebook_url' => '',
            'linkedin_url' => '',
            'youtube_url' => '',
            'instagram_url' => '',
            'hero_image' => 'images/hero.jpg',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => in_array($key, ['registration_open'], true) ? 'bool' : 'string'],
            );
        }
    }
}
