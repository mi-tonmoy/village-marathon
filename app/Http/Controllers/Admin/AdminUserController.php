<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.admins.index', [
            'admins' => User::query()->where('is_admin', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'নাম লিখুন।',
            'email.required' => 'ইমেইল লিখুন।',
            'email.unique' => 'এই ইমেইল ইতিমধ্যে ব্যবহৃত।',
            'password.required' => 'পাসওয়ার্ড দিন।',
            'password.min' => 'পাসওয়ার্ড অন্তত ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড নিশ্চিতকরণ মেলেনি।',
        ]);

        $admin = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => true,
        ]);

        ActivityLogger::log('admin.created', $admin, 'নতুন প্রশাসক তৈরি করা হয়েছে', ['email' => $admin->email]);

        return redirect()->route('admin.admins.index')->with('success', 'নতুন প্রশাসক তৈরি করা হয়েছে।');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            throw ValidationException::withMessages([
                'admin' => 'নিজের অ্যাকাউন্ট মুছে ফেলা যাবে না।',
            ]);
        }

        $adminCount = User::query()->where('is_admin', true)->count();
        if ($adminCount <= 1) {
            throw ValidationException::withMessages([
                'admin' => 'অন্তত একজন প্রশাসক থাকতে হবে।',
            ]);
        }

        $user->forceFill(['is_admin' => false])->save();
        ActivityLogger::log('admin.revoked', $user, 'প্রশাসক অনুমতি প্রত্যাহার করা হয়েছে', ['email' => $user->email]);

        return redirect()->route('admin.admins.index')->with('success', 'প্রশাসক অনুমতি প্রত্যাহার করা হয়েছে।');
    }
}
