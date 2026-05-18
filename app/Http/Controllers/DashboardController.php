<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Today's entries
        $todayEntries = Entry::forUser($user->id)
            ->onDate(today()->toDateString())
            ->with('financialRecord')
            ->orderByDesc('created_at')
            ->get();

        // On This Day (same date, previous years)
        $onThisDay = Entry::forUser($user->id)
            ->onThisDay()
            ->with('financialRecord')
            ->orderByDesc('entry_date')
            ->limit(5)
            ->get();

        // Recent entries (last 10)
        $recentEntries = Entry::forUser($user->id)
            ->with('financialRecord')
            ->orderByDesc('entry_date')
            ->limit(10)
            ->get();

        // Starred entries
        $starredEntries = Entry::forUser($user->id)
            ->starred()
            ->orderByDesc('entry_date')
            ->limit(5)
            ->get();

        // Financial summaries
        $loansGivenOutstanding = $user->totalLoansGiven();
        $loansTakenOutstanding = $user->totalLoansTaken();
        $sadaqahThisYear       = $user->totalSadaqah(now()->year);

        // Overdue loans
        $overdueLoans = FinancialRecord::where('user_id', $user->id)
            ->overdue()
            ->with('entry')
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // Entry count by type (for stats)
        $entryCounts = Entry::forUser($user->id)
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        // Total entries
        $totalEntries = Entry::forUser($user->id)->count();

        // Years with entries (for the "Time Machine" feature)
        $yearsWithEntries = Entry::forUser($user->id)
            ->selectRaw('YEAR(entry_date) as year, COUNT(*) as count')
            ->groupBy('year')
            ->orderByDesc('year')
            ->get();

        return view('dashboard.index', compact(
            'todayEntries',
            'onThisDay',
            'recentEntries',
            'starredEntries',
            'loansGivenOutstanding',
            'loansTakenOutstanding',
            'sadaqahThisYear',
            'overdueLoans',
            'entryCounts',
            'totalEntries',
            'yearsWithEntries',
        ));
    }

    public function onThisDay()
    {
        $user = Auth::user();

        $entries = Entry::forUser($user->id)
            ->onThisDay()
            ->with(['financialRecord', 'attachments'])
            ->orderByDesc('entry_date')
            ->paginate(20);

        return view('dashboard.on-this-day', compact('entries'));
    }
}
