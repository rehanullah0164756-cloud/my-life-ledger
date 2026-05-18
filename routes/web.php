<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC ──────────────────────────────────────────────────────
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

// ─── LANGUAGE SWITCHER (works for guests and auth users) ─────────
Route::post('/language/switch', [LanguageController::class, 'switch'])->name('language.switch');

// ─── AUTHENTICATED ────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/on-this-day', [DashboardController::class, 'onThisDay'])->name('on-this-day');

    Route::resource('entries', EntryController::class);
    Route::patch('/entries/{entry}/star', [EntryController::class, 'toggleStar'])->name('entries.star');

    Route::get('/finances', [LoanController::class, 'index'])->name('loans.index');
    Route::patch('/finances/{record}/settle', [LoanController::class, 'settle'])->name('loans.settle');

    Route::resource('contacts', ContactController::class)->except(['edit', 'create']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/attachments/{attachment}', function (\App\Models\Attachment $attachment) {
        abort_unless($attachment->user_id === auth()->id(), 403);
        return \Illuminate\Support\Facades\Storage::disk($attachment->disk)
            ->response($attachment->file_path, $attachment->original_name);
    })->name('attachments.show');

    Route::delete('/attachments/{attachment}', function (\App\Models\Attachment $attachment) {
        abort_unless($attachment->user_id === auth()->id(), 403);
        $attachment->delete();
        return back()->with('success', __('app.messages.attachment_deleted'));
    })->name('attachments.destroy');

});

require __DIR__.'/auth.php';
