<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Site\AboutController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\FAQController;
use App\Http\Controllers\Site\GalleryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\RegistrationController;
use App\Http\Controllers\Site\StatusController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/register', [RegistrationController::class, 'create'])->name('register');
Route::post('/register', [RegistrationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register.store');
Route::get('/register/success/{code}', [RegistrationController::class, 'success'])->name('register.success');

Route::get('/status', [StatusController::class, 'index'])->name('status');
Route::post('/status', [StatusController::class, 'lookup'])
    ->middleware('throttle:10,1')
    ->name('status.lookup');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/faq', [FAQController::class, 'index'])->name('faq');

/*
|--------------------------------------------------------------------------
| Authentication (admin only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin backend
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('registrations/export/csv', [AdminRegistrationController::class, 'exportCsv'])->name('registrations.export.csv');
    Route::get('registrations/export/pdf', [AdminRegistrationController::class, 'exportPdf'])->name('registrations.export.pdf');
    Route::post('registrations/bulk', [AdminRegistrationController::class, 'bulk'])->name('registrations.bulk');

    Route::get('registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('registrations/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
    Route::get('registrations/{registration}/edit', [AdminRegistrationController::class, 'edit'])->name('registrations.edit');
    Route::put('registrations/{registration}', [AdminRegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('registrations/{registration}', [AdminRegistrationController::class, 'destroy'])->name('registrations.destroy');
    Route::post('registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');
    Route::post('registrations/{registration}/send-bib', [AdminRegistrationController::class, 'sendBib'])->name('registrations.send-bib');
    Route::post('registrations/{registration}/regenerate-bib', [AdminRegistrationController::class, 'regenerateBib'])->name('registrations.regenerate-bib');

    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('gallery', [GalleryImageController::class, 'index'])->name('gallery.index');
    Route::post('gallery', [GalleryImageController::class, 'store'])->name('gallery.store');
    Route::get('gallery/{image}/edit', [GalleryImageController::class, 'edit'])->name('gallery.edit');
    Route::put('gallery/{image}', [GalleryImageController::class, 'update'])->name('gallery.update');
    Route::delete('gallery/{image}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('admins', [AdminUserController::class, 'index'])->name('admins.index');
    Route::post('admins', [AdminUserController::class, 'store'])->name('admins.store');
    Route::delete('admins/{user}', [AdminUserController::class, 'destroy'])->name('admins.destroy');
});

/*
|--------------------------------------------------------------------------
| Public file serving (fallback when public/storage symlink is missing)
|--------------------------------------------------------------------------
| Gallery images and payment screenshots are stored on the public disk
| (storage/app/public/...) and referenced via APP_URL/storage/.... This
| route serves them directly from storage when the public/storage symlink
| cannot be created on shared hosting.
*/
Route::get('/storage/{path}', function (string $path) {
    $fullPath = Storage::disk('public')->path($path);
    if (! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('storage.serve');
