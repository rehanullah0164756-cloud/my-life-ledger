<?php

namespace App\Http\Controllers;

use App\Models\FinancialRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $loansGiven = FinancialRecord::where('user_id', $user->id)
            ->loansGiven()
            ->with(['entry', 'contact'])
            ->orderByDesc('created_at')
            ->get();

        $loansTaken = FinancialRecord::where('user_id', $user->id)
            ->loansTaken()
            ->with(['entry', 'contact'])
            ->orderByDesc('created_at')
            ->get();

        $sadaqah = FinancialRecord::where('user_id', $user->id)
            ->sadaqah()
            ->with(['entry', 'contact'])
            ->orderByDesc('created_at')
            ->get();

        $overdueLoans = FinancialRecord::where('user_id', $user->id)
            ->overdue()
            ->with(['entry', 'contact'])
            ->orderBy('due_date')
            ->get();

        // Summaries
        $summary = [
            'loans_given_total'       => $loansGiven->sum('amount'),
            'loans_given_outstanding' => $loansGiven->where('status', '!=', 'settled')->sum(fn($r) => $r->balance),
            'loans_given_settled'     => $loansGiven->where('status', 'settled')->count(),
            'loans_taken_total'       => $loansTaken->sum('amount'),
            'loans_taken_outstanding' => $loansTaken->where('status', '!=', 'settled')->sum(fn($r) => $r->balance),
            'sadaqah_this_year'       => $sadaqah->filter(fn($r) => $r->created_at->year === now()->year)->sum('amount'),
            'sadaqah_all_time'        => $sadaqah->sum('amount'),
            'overdue_count'           => $overdueLoans->count(),
        ];

        $currency = $user->currency;

        return view('loans.index', compact(
            'loansGiven', 'loansTaken', 'sadaqah', 'overdueLoans', 'summary', 'currency'
        ));
    }

    public function settle(Request $request, FinancialRecord $record): RedirectResponse
    {
        abort_unless($record->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'amount_paid'       => 'required|numeric|min:0',
            'settled_at'        => 'required|date',
            'settlement_notes'  => 'nullable|string|max:500',
        ]);

        $newPaid = $record->amount_paid + $validated['amount_paid'];
        $status  = $newPaid >= $record->amount ? 'settled' : 'partial';

        $record->update([
            'amount_paid'       => $newPaid,
            'status'            => $status,
            'settled_at'        => $status === 'settled' ? $validated['settled_at'] : null,
            'settlement_notes'  => $validated['settlement_notes'],
        ]);

        return back()->with('success', $status === 'settled' ? 'Loan marked as fully settled!' : 'Partial payment recorded.');
    }
}
