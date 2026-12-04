<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(SettingService $settings): View
    {
        return view('admin.settings.edit', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, SettingService $settings): RedirectResponse
    {
        $data = $request->validate([
            'event_name' => ['required', 'string', 'max:120'],
            'event_year' => ['required', 'digits:4'],
            'event_date' => ['required', 'string', 'max:80'],
            'event_date_iso' => ['nullable', 'date'],
            'event_venue' => ['required', 'string', 'max:150'],
            'event_route' => ['nullable', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:0', 'max:100000'],
            'bkash_number' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'bkash_instructions' => ['nullable', 'string', 'max:1000'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:40'],
            'contact_address' => ['required', 'string', 'max:200'],
            'facebook_url' => ['nullable', 'url', 'max:200'],
            'linkedin_url' => ['nullable', 'url', 'max:200'],
            'youtube_url' => ['nullable', 'url', 'max:200'],
            'instagram_url' => ['nullable', 'url', 'max:200'],
        ], [
            'event_name.required' => 'ইভেন্টের নাম লিখুন।',
            'capacity.required' => 'সর্বোচ্চ ক্যাপাসিটি লিখুন।',
            'bkash_number.regex' => 'সঠিক বিকাশ নম্বর লিখুন (যেমন: 017XXXXXXXX)।',
            'contact_email.required' => 'যোগাযোগের ইমেইল লিখুন।',
            'facebook_url.url' => 'সঠিক ফেসবুক URL দিন।',
        ]);

        $data['registration_open'] = $request->boolean('registration_open');
        $data['event_year'] = (int) $data['event_year'];

        $settings->setMany($data);

        ActivityLogger::log('settings.updated', null, 'সেটিংস আপডেট করা হয়েছে');

        return redirect()->route('admin.settings.edit')->with('success', 'সেটিংস সংরক্ষণ করা হয়েছে।');
    }
}
