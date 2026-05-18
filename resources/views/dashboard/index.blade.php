@extends('layouts.app')

@section('title', __('app.dashboard.title'))
@section('page-title', __('app.dashboard.title'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6 animate-fade-up">

    {{-- ─── STATS ROW ──────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5">
            <div class="text-3xl font-display font-bold text-ink-900">{{ number_format($totalEntries) }}</div>
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mt-1">
                {{ __('app.dashboard.total_entries') }}
            </div>
        </div>

        <div class="card p-5">
            <div class="text-3xl font-display font-bold text-forest-700">
                {{ number_format($loansGivenOutstanding, 0) }}
                <span class="text-base font-body font-normal text-ink-400">SAR</span>
            </div>
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mt-1">
                {{ __('app.dashboard.loans_outstanding') }}
            </div>
        </div>

        <div class="card p-5">
            <div class="text-3xl font-display font-bold text-red-600">
                {{ number_format($loansTakenOutstanding, 0) }}
                <span class="text-base font-body font-normal text-ink-400">SAR</span>
            </div>
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mt-1">
                {{ __('app.dashboard.i_still_owe') }}
            </div>
        </div>

        <div class="card p-5">
            <div class="text-3xl font-display font-bold text-emerald-600">
                {{ number_format($sadaqahThisYear, 0) }}
                <span class="text-base font-body font-normal text-ink-400">SAR</span>
            </div>
            <div class="text-xs font-semibold text-ink-400 uppercase tracking-wide mt-1">
                {{ __('app.dashboard.sadaqah_this_year', ['year' => now()->year]) }}
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- ─── TODAY'S ENTRIES ─────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-display font-semibold text-ink-900">
                    📅 {{ __('app.dashboard.today') }} — {{ now()->format('d F Y') }}
                </h2>

                <a href="{{ route('entries.create', ['date' => today()->toDateString()]) }}"
                   class="btn-primary text-xs">
                    {{ __('app.entries.new_entry') }}
                </a>
            </div>

            @forelse($todayEntries as $entry)
                @include('entries._card', ['entry' => $entry])
            @empty
                <div class="card p-8 text-center">
                    <div class="text-4xl mb-3">📖</div>

                    <div class="font-display text-lg text-ink-700">
                        {{ __('app.dashboard.nothing_today') }}
                    </div>

                    <div class="text-sm text-ink-400 mt-1 mb-4">
                        {{ __('app.dashboard.start_writing') }}
                    </div>

                    <a href="{{ route('entries.create') }}" class="btn-primary">
                        {{ __('app.dashboard.write_first_entry') }}
                    </a>
                </div>
            @endforelse

            {{-- ─── RECENT ENTRIES ─────────────────────────── --}}
            @if($recentEntries->count())
            <div class="mt-8">
                <div class="flex items-center justify-between mb-3">

                    <h2 class="text-lg font-display font-semibold text-ink-900">
                        {{ __('app.dashboard.recent_entries') }}
                    </h2>

                    <a href="{{ route('entries.index') }}"
                       class="text-xs text-forest-700 hover:underline">
                        {{ __('app.dashboard.view_all') }}
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($recentEntries->skip($todayEntries->count())->take(5) as $entry)
                        @include('entries._card', ['entry' => $entry, 'compact' => true])
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- ─── RIGHT SIDEBAR ───────────────────────────────── --}}
        <div class="space-y-5">

            {{-- On This Day --}}
            @if($onThisDay->count())
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">

                    <h3 class="font-display font-semibold text-ink-900">
                        🕰️ {{ __('app.dashboard.on_this_day') }}
                    </h3>

                    <a href="{{ route('on-this-day') }}"
                       class="text-xs text-forest-700 hover:underline">
                        {{ __('app.dashboard.all_memories') }}
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($onThisDay as $memory)
                    <a href="{{ route('entries.show', $memory) }}"
                       class="block p-3 bg-sand-50 rounded-xl hover:bg-sand-100 transition-colors">

                        <div class="flex items-center gap-2 mb-1">
                            <span>{{ $memory->type_meta['icon'] }}</span>
                            <span class="text-xs font-bold text-ink-400">
                                {{ $memory->entry_date->year }}
                            </span>
                        </div>

                        <div class="text-sm font-medium text-ink-800 line-clamp-2">
                            {{ $memory->title }}
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Overdue Loans --}}
            @if($overdueLoans->count())
            <div class="card p-5 border-red-200 bg-red-50">

                <h3 class="font-display font-semibold text-red-800 mb-3">
                    ⚠️ {{ __('app.dashboard.overdue_loans') }}
                </h3>

                <div class="space-y-2">
                    @foreach($overdueLoans as $loan)
                    <div class="flex items-center justify-between text-sm">

                        <div>
                            <div class="font-medium text-ink-800">
                                {{ $loan->person_name }}
                            </div>

                            <div class="text-xs text-red-500">
                                {{ __('app.dashboard.due', ['date' => $loan->due_date->format('d M Y')]) }}
                            </div>
                        </div>

                        <div class="font-semibold text-red-700">
                            {{ number_format($loan->balance, 0) }} SAR
                        </div>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('loans.index') }}"
                   class="block mt-3 text-center text-xs font-medium text-red-700 hover:underline">

                    {{ __('app.dashboard.manage_finances') }}
                </a>
            </div>
            @endif

            {{-- Starred Entries --}}
            @if($starredEntries->count())
            <div class="card p-5">

                <h3 class="font-display font-semibold text-ink-900 mb-3">
                    ⭐ {{ __('app.dashboard.starred') }}
                </h3>

                <div class="space-y-2">
                    @foreach($starredEntries as $entry)
                    <a href="{{ route('entries.show', $entry) }}"
                       class="block text-sm text-ink-700 hover:text-forest-700 transition-colors">

                        <span class="mr-1">{{ $entry->type_meta['icon'] }}</span>

                        {{ Str::limit($entry->title, 40) }}

                        <span class="text-xs text-ink-400 block ml-5">
                            {{ $entry->entry_date->format('d M Y') }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Years Timeline --}}
            @if($yearsWithEntries->count() > 1)
            <div class="card p-5">

                <h3 class="font-display font-semibold text-ink-900 mb-3">
                    📅 {{ __('app.dashboard.your_timeline') }}
                </h3>

                <div class="space-y-2">
                    @foreach($yearsWithEntries as $row)

                    <a href="{{ route('entries.index', ['year' => $row->year]) }}"
                       class="flex items-center justify-between py-1 text-sm hover:text-forest-700 transition-colors">

                        <span class="font-medium">{{ $row->year }}</span>

                        <span class="text-xs text-ink-400 bg-sand-100 px-2 py-0.5 rounded-full">
                            {{ __('app.dashboard.entries_count', ['count' => $row->count]) }}
                        </span>
                    </a>

                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
