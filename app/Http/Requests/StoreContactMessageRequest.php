<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'regex:/^01[3-9]\d{8}$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'আপনার নাম লিখুন।',
            'email.required' => 'ইমেইল ঠিকানা লিখুন।',
            'email.email' => 'সঠিক ইমেইল ঠিকানা লিখুন।',
            'phone.regex' => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন।',
            'message.required' => 'আপনার বার্তা লিখুন।',
            'website.prohibited' => 'অবৈধ অনুরোধ।',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'নাম',
            'email' => 'ইমেইল',
            'phone' => 'মোবাইল নম্বর',
            'subject' => 'বিষয়',
            'message' => 'বার্তা',
        ];
    }
}
