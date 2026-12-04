<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'registration_code' => ['nullable', 'string', 'max:40'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'মোবাইল নম্বর লিখুন।',
            'phone.regex' => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন।',
            'registration_code.required' => 'রেজিস্ট্রেশন কোড লিখুন।',
            'website.prohibited' => 'অবৈধ অনুরোধ।',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => 'মোবাইল নম্বর',
            'registration_code' => 'রেজিস্ট্রেশন কোড',
        ];
    }
}
