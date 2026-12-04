<?php

namespace App\Http\Requests;

use App\Services\SettingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $year = app(SettingService::class)->int('event_year', 2027);

        return [
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('registrations', 'phone')->where('event_year', $year)->whereNull('deleted_at')],
            'email' => ['required', 'email', 'max:150', Rule::unique('registrations', 'email')->where('event_year', $year)->whereNull('deleted_at')],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'dob' => ['required', 'date', 'before:-5 years'],
            'address' => ['required', 'string', 'max:500'],
            'race_category_id' => [
                'required',
                Rule::exists('race_categories', 'id')->where('is_active', true),
            ],
            'tshirt_size' => ['required', Rule::in(['S', 'M', 'L', 'XL', 'XXL'])],
            'bkash_sender_number' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'bkash_trx_id' => ['required', 'string', 'max:40', 'unique:registrations,bkash_trx_id'],
            'payment_screenshot' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'আপনার পূর্ণ নাম লিখুন।',
            'phone.required' => 'মোবাইল নম্বর লিখুন।',
            'phone.regex' => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন (যেমন: 017XXXXXXXX)।',
            'phone.unique' => 'এই মোবাইল নম্বর দিয়ে ইতিমধ্যে নিবন্ধন করা হয়েছে।',
            'email.required' => 'ইমেইল ঠিকানা লিখুন।',
            'email.email' => 'সঠিক ইমেইল ঠিকানা লিখুন।',
            'email.unique' => 'এই ইমেইল দিয়ে ইতিমধ্যে নিবন্ধন করা হয়েছে।',
            'gender.required' => 'লিঙ্গ নির্বাচন করুন।',
            'dob.required' => 'জন্মতারিখ দিন।',
            'dob.before' => 'অংশগ্রহণের জন্য ন্যূনতম বয়সসীমা পূরণ হচ্ছে না।',
            'address.required' => 'ঠিকানা লিখুন।',
            'race_category_id.required' => 'রেস ক্যাটাগরি নির্বাচন করুন।',
            'race_category_id.exists' => 'নির্বাচিত ক্যাটাগরি সক্রিয় নয়।',
            'tshirt_size.required' => 'টি-শার্ট সাইজ নির্বাচন করুন।',
            'bkash_sender_number.required' => 'বিকাশ প্রেরকের নম্বর লিখুন।',
            'bkash_sender_number.regex' => 'বিকাশ প্রেরকের সঠিক ১১ ডিজিটের নম্বর লিখুন।',
            'bkash_trx_id.required' => 'বিকাশ ট্রানজেকশন আইডি (TrxID) লিখুন।',
            'bkash_trx_id.unique' => 'এই ট্রানজেকশন আইডি আগে ব্যবহার করা হয়েছে।',
            'payment_screenshot.image' => 'পেমেন্ট স্ক্রিনশট অবশ্যই একটি ছবি হতে হবে।',
            'payment_screenshot.max' => 'স্ক্রিনশটের আকার ৪ মেগাবাইটের বেশি হতে পারবে না।',
            'consent.accepted' => 'শর্তাবলীতে সম্মতি দিন।',
            'website.prohibited' => 'অবৈধ অনুরোধ।',
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'পূর্ণ নাম',
            'phone' => 'মোবাইল নম্বর',
            'email' => 'ইমেইল',
            'gender' => 'লিঙ্গ',
            'dob' => 'জন্মতারিখ',
            'address' => 'ঠিকানা',
            'race_category_id' => 'রেস ক্যাটাগরি',
            'tshirt_size' => 'টি-শার্ট সাইজ',
            'bkash_sender_number' => 'বিকাশ প্রেরকের নম্বর',
            'bkash_trx_id' => 'ট্রানজেকশন আইডি',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function validatedData(): array
    {
        $data = $this->safe()->except(['website', 'consent', 'payment_screenshot']);
        $data['consent'] = true;

        if ($this->hasFile('payment_screenshot')) {
            $data['payment_screenshot'] = $this->file('payment_screenshot');
        }

        return $data;
    }
}
