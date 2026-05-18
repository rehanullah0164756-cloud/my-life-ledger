@extends('layouts.app')
@section('title', 'Finances — Loans & Sadaqah')
@section('page-title', 'Finances')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- ─── SUMMARY CARDS ──────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5 border-l-4 border-forest-600">
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mb-1">Outstanding (Given)</div>
            <div class="text-2xl font-display font-bold text-forest-700">
                {{ number_format($summary['loans_given_outstanding'], 0) }}
                <span class="text-sm font-body font-normal text-ink-400">{{ $currency }}</span>
            </div>
            <div class="text-xs text-ink-400 mt-1">{{ $loansGiven->where('status','!=','settled')->count() }} active loans</div>
        </div>
        <div class="card p-5 border-l-4 border-red-500">
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mb-1">I Still Owe</div>
            <div class="text-2xl font-display font-bold text-red-600">
                {{ number_format($summary['loans_taken_outstanding'], 0) }}
                <span class="text-sm font-body font-normal text-ink-400">{{ $currency }}</span>
            </div>
            <div class="text-xs text-ink-400 mt-1">{{ $loansTaken->where('status','!=','settled')->count() }} pending</div>
        </div>
        <div class="card p-5 border-l-4 border-emerald-500">
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mb-1">Sadaqah {{ now()->year }}</div>
            <div class="text-2xl font-display font-bold text-emerald-600">
                {{ number_format($summary['sadaqah_this_year'], 0) }}
                <span class="text-sm font-body font-normal text-ink-400">{{ $currency }}</span>
            </div>
            <div class="text-xs text-ink-400 mt-1">All time: {{ number_format($summary['sadaqah_all_time'], 0) }} {{ $currency }}</div>
        </div>
        <div class="card p-5 border-l-4 border-amber-500">
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mb-1">Overdue Loans</div>
            <div class="text-2xl font-display font-bold text-amber-600">{{ $summary['overdue_count'] }}</div>
            <div class="text-xs text-ink-400 mt-1">Need attention</div>
        </div>
    </div>

    {{-- ─── OVERDUE ALERT ───────────────────────────────────────── --}}
    @if($overdueLoans->count())
    <div class="card p-5 bg-red-50 border-red-200">
        <h3 class="font-display font-semibold text-red-800 mb-3">⚠️ Overdue Loans</h3>
        <div class="space-y-3">
            @foreach($overdueLoans as $loan)
            <div class="flex items-center justify-between p-3 bg-white rounded-xl border border-red-100">
                <div>
                    <div class="font-medium text-ink-800">{{ $loan->person_name }}</div>
                    <div class="text-xs text-ink-500">{{ $loan->entry->title }} · Due: <span class="text-red-600 font-semibold">{{ $loan->due_date->format('d M Y') }}</span> ({{ $loan->due_date->diffForHumans() }})</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-red-700">{{ number_format($loan->balance, 0) }} {{ $loan->currency }}</div>
                    <a href="{{ route('entries.show', $loan->entry) }}" class="text-xs text-forest-700 hover:underline">View →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-6">

        {{-- ─── LOANS GIVEN ─────────────────────────────────────── --}}
        <div class="card">
            <div class="p-5 border-b border-sand-100 flex items-center justify-between">
                <h2 class="font-display font-semibold text-ink-900">💸 Loans Given</h2>
                <a href="{{ route('entries.create', ['type' => 'loan_given']) }}" class="btn-primary text-xs">+ Add</a>
            </div>
            <div class="divide-y divide-sand-50">
                @forelse($loansGiven as $loan)
                <div class="p-4 hover:bg-sand-50 transition-colors" x-data="{ settleOpen: false }">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-ink-800 text-sm">{{ $loan->person_name }}</span>
                                <span class="badge text-xs
                                    {{ $loan->status === 'settled' ? 'bg-green-50 text-green-700' :
                                       ($loan->status === 'partial' ? 'bg-yellow-50 text-yellow-700' :
                                       ($loan->is_overdue ? 'bg-red-50 text-red-700' : 'bg-sand-100 text-ink-500')) }}">
                                    {{ $loan->status === 'settled' ? '✅ Settled' :
                                       ($loan->status === 'partial' ? '⚡ Partial' :
                                       ($loan->is_overdue ? '⚠️ Overdue' : '🕐 Pending')) }}
                                </span>
                            </div>
                            <div class="text-xs text-ink-400 mt-0.5">
                                {{ $loan->entry->entry_date->format('d M Y') }}
                                @if($loan->purpose) · {{ Str::limit($loan->purpose, 40) }} @endif
                            </div>
                            @if($loan->due_date && $loan->status !== 'settled')
                                <div class="text-xs {{ $loan->is_overdue ? 'text-red-500' : 'text-ink-400' }} mt-0.5">
                                    Due: {{ $loan->due_date->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="font-bold text-ink-900">{{ number_format($loan->amount, 0) }} {{ $loan->currency }}</div>
                            @if($loan->status === 'partial')
                                <div class="text-xs text-amber-600">Balance: {{ number_format($loan->balance, 0) }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    @if($loan->status !== 'settled')
                    <div class="mt-2 flex gap-2">
                        <button @click="settleOpen=!settleOpen" class="text-xs text-forest-700 hover:underline">
                            Record Payment
                        </button>
                        <a href="{{ route('entries.show', $loan->entry) }}" class="text-xs text-ink-400 hover:text-ink-700">
                            View Entry →
                        </a>
                    </div>
                    <div x-show="settleOpen" x-transition class="mt-3 p-3 bg-sand-50 rounded-xl">
                        <form action="{{ route('loans.settle', $loan) }}" method="POST" class="flex gap-2 flex-wrap">
                            @csrf @method('PATCH')
                            <input type="number" name="amount_paid" step="0.01" min="0.01"
                                   placeholder="Amount paid" max="{{ $loan->balance }}"
                                   class="input flex-1 min-w-24 text-xs py-1.5" required>
                            <input type="date" name="settled_at" value="{{ today()->toDateString() }}"
                                   class="input w-auto text-xs py-1.5" required>
                            <input type="text" name="settlement_notes" placeholder="Note (optional)"
                                   class="input flex-1 text-xs py-1.5">
                            <button type="submit" class="btn-primary text-xs py-1.5">Save</button>
                        </form>
                    </div>
                    @else
                    <div class="mt-1">
                        <a href="{{ route('entries.show', $loan->entry) }}" class="text-xs text-ink-400 hover:text-ink-700">
                            View Entry →
                        </a>
                    </div>
                    @endif
                </div>
                @empty
                <div class="p-8 text-center text-ink-400 text-sm">No loans given yet.</div>
                @endforelse
            </div>
        </div>

        {{-- ─── LOANS TAKEN ─────────────────────────────────────── --}}
        <div class="card">
            <div class="p-5 border-b border-sand-100 flex items-center justify-between">
                <h2 class="font-display font-semibold text-ink-900">💰 Loans Taken</h2>
                <a href="{{ route('entries.create', ['type' => 'loan_taken']) }}" class="btn-primary text-xs">+ Add</a>
            </div>
            <div class="divide-y divide-sand-50">
                @forelse($loansTaken as $loan)
                <div class="p-4 hover:bg-sand-50 transition-colors" x-data="{ settleOpen: false }">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-ink-800 text-sm">{{ $loan->person_name }}</span>
                                <span class="badge text-xs
                                    {{ $loan->status === 'settled' ? 'bg-green-50 text-green-700' :
                                       ($loan->is_overdue ? 'bg-red-50 text-red-700' : 'bg-sand-100 text-ink-500') }}">
                                    {{ $loan->status === 'settled' ? '✅ Settled' :
                                       ($loan->is_overdue ? '⚠️ Overdue' : '🕐 Pending') }}
                                </span>
                            </div>
                            <div class="text-xs text-ink-400 mt-0.5">
                                {{ $loan->entry->entry_date->format('d M Y') }}
                                @if($loan->purpose) · {{ $loan->purpose }} @endif
                            </div>
                            @if($loan->due_date && $loan->status !== 'settled')
                                <div class="text-xs {{ $loan->is_overdue ? 'text-red-500 font-semibold' : 'text-ink-400' }} mt-0.5">
                                    Due: {{ $loan->due_date->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="font-bold text-red-700">{{ number_format($loan->amount, 0) }} {{ $loan->currency }}</div>
                            @if($loan->status === 'partial')
                                <div class="text-xs text-amber-600">Balance: {{ number_format($loan->balance, 0) }}</div>
                            @endif
                        </div>
                    </div>
                    @if($loan->status !== 'settled')
                    <div class="mt-2 flex gap-2">
                        <button @click="settleOpen=!settleOpen" class="text-xs text-forest-700 hover:underline">
                            Mark Paid
                        </button>
                        <a href="{{ route('entries.show', $loan->entry) }}" class="text-xs text-ink-400 hover:text-ink-700">
                            View Entry →
                        </a>
                    </div>
                    <div x-show="settleOpen" x-transition class="mt-3 p-3 bg-sand-50 rounded-xl">
                        <form action="{{ route('loans.settle', $loan) }}" method="POST" class="flex gap-2 flex-wrap">
                            @csrf @method('PATCH')
                            <input type="number" name="amount_paid" step="0.01" min="0.01"
                                   max="{{ $loan->balance }}" placeholder="Amount paid"
                                   class="input flex-1 min-w-24 text-xs py-1.5" required>
                            <input type="date" name="settled_at" value="{{ today()->toDateString() }}"
                                   class="input w-auto text-xs py-1.5" required>
                            <input type="text" name="settlement_notes" placeholder="Note (optional)"
                                   class="input flex-1 text-xs py-1.5">
                            <button type="submit" class="btn-primary text-xs py-1.5">Save</button>
                        </form>
                    </div>
                    @endif
                </div>
                @empty
                <div class="p-8 text-center text-ink-400 text-sm">No loans taken yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ─── SADAQAH ─────────────────────────────────────────────── --}}
    <div class="card">
        <div class="p-5 border-b border-sand-100 flex items-center justify-between">
            <h2 class="font-display font-semibold text-ink-900">🤲 Sadaqah & Donations</h2>
            <a href="{{ route('entries.create', ['type' => 'sadaqah']) }}" class="btn-primary text-xs">+ Add</a>
        </div>
        @if($sadaqah->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-sand-50 text-xs text-ink-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Date</th>
                        <th class="px-5 py-3 text-left">Recipient / Purpose</th>
                        <th class="px-5 py-3 text-left">Year</th>
                        <th class="px-5 py-3 text-right">Amount</th>
                        <th class="px-5 py-3 text-center">Entry</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-50">
                    @foreach($sadaqah as $s)
                    <tr class="hover:bg-sand-50 transition-colors">
                        <td class="px-5 py-3 text-ink-600">{{ $s->entry->entry_date->format('d M Y') }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-ink-800">{{ $s->person_name ?? '—' }}</div>
                            @if($s->purpose)
                                <div class="text-xs text-ink-400">{{ Str::limit($s->purpose, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-ink-500">{{ $s->created_at->year }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-emerald-700">
                            {{ number_format($s->amount, 0) }} {{ $s->currency }}
                        </td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('entries.show', $s->entry) }}" class="text-forest-700 hover:underline text-xs">View →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-emerald-50">
                    <tr>
                        <td colspan="3" class="px-5 py-3 font-semibold text-emerald-800 text-sm">Total All Time</td>
                        <td class="px-5 py-3 text-right font-bold text-emerald-700 text-lg font-display">
                            {{ number_format($summary['sadaqah_all_time'], 0) }} {{ $currency }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
            <div class="p-8 text-center text-ink-400 text-sm">No sadaqah recorded yet.</div>
        @endif
    </div>

</div>
@endsection
