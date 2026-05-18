<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Entry;
use App\Models\User;
use App\Models\FinancialRecord;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ─── SCHEDULED TASKS ─────────────────────────────────────────────

// Daily: Send "On This Day" email to users who opted in (8am Riyadh time)
Schedule::call(function () {
    $users = User::where('on_this_day_notifications', true)->get();
    foreach ($users as $user) {
        $memories = Entry::forUser($user->id)->onThisDay()->count();
        if ($memories > 0) {
            // Dispatch job: \App\Jobs\SendOnThisDayEmail::dispatch($user);
        }
    }
})->dailyAt('08:00')->timezone('Asia/Riyadh')->name('on-this-day-emails');

// Daily: Check for overdue loans and send reminders (9am Riyadh time)
Schedule::call(function () {
    $overdueRecords = FinancialRecord::overdue()
        ->with(['user', 'entry'])
        ->get();
    foreach ($overdueRecords as $record) {
        if ($record->user->loan_reminders) {
            // Dispatch job: \App\Jobs\SendLoanReminderEmail::dispatch($record);
        }
    }
})->dailyAt('09:00')->timezone('Asia/Riyadh')->name('loan-reminders');

// Daily: Send entry reminders
Schedule::call(function () {
    Entry::where('remind_on', today()->toDateString())
        ->where('reminder_sent', false)
        ->with('user')
        ->chunk(100, function ($entries) {
            foreach ($entries as $entry) {
                // Dispatch job: \App\Jobs\SendEntryReminderEmail::dispatch($entry);
                $entry->update(['reminder_sent' => true]);
            }
        });
})->daily()->name('entry-reminders');
