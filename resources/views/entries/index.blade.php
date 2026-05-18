@extends('layouts.app')
@section('title', 'My Entries')
@section('page-title', 'My Entries')

@section('content')
<div class="max-w-6xl mx-auto" x-data="{ filtersOpen: false }">

    {{-- ─── SEARCH & FILTER BAR ──────────────────────────────── --}}
    <div class="card p-4 mb-6">
        <form action="{{ route('entries.index') }}" method="GET" id="filter-form">
            <div class="flex gap-3 flex-wrap">
                {{-- Search --}}
                <div class="flex-1 min-w-48">
                    <input type="search" name="q" value="{{ request('q') }}"
                           placeholder="Search entries, places, people…"
                           class="input">
                </div>
                {{-- Type --}}
                <select name="type" class="input w-auto" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    @foreach($entryTypes as $key => $meta)
                        <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                            {{ $meta['icon'] }} {{ $meta['label'] }}
                        </option>
                    @endforeach
                </select>
                {{-- Year --}}
                <select name="year" class="input w-auto" onchange="this.form.submit()">
                    <option value="">All Years</option>
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                {{-- Mood --}}
                <select name="mood" class="input w-auto" onchange="this.form.submit()">
                    <option value="">Any Mood</option>
                    @foreach($moods as $key => $meta)
                        <option value="{{ $key }}" {{ request('mood') == $key ? 'selected' : '' }}>
                            {{ $meta['emoji'] }} {{ $meta['label'] }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary">Search</button>

                @if(request()->anyFilled(['q','type','year','mood','tag','contact_id','date','location','starred']))
                    <a href="{{ route('entries.index') }}" class="btn-secondary">Clear</a>
                @endif
            </div>

            {{-- Active filter chips --}}
            @if(request()->anyFilled(['q','type','year','mood','tag','location']))
            <div class="flex gap-2 flex-wrap mt-3 pt-3 border-t border-sand-100">
                @if(request('q'))
                    <span class="badge bg-forest-50 text-forest-700">🔍 "{{ request('q') }}"</span>
                @endif
                @if(request('type') && isset($entryTypes[request('type')]))
                    <span class="badge bg-forest-50 text-forest-700">{{ $entryTypes[request('type')]['icon'] }} {{ $entryTypes[request('type')]['label'] }}</span>
                @endif
                @if(request('year'))
                    <span class="badge bg-sand-100 text-ink-700">📅 {{ request('year') }}</span>
                @endif
                @if(request('mood') && isset($moods[request('mood')]))
                    <span class="badge bg-sand-100 text-ink-700">{{ $moods[request('mood')]['emoji'] }} {{ $moods[request('mood')]['label'] }}</span>
                @endif
                @if(request('tag'))
                    <span class="badge bg-forest-50 text-forest-700">#{{ request('tag') }}</span>
                @endif
            </div>
            @endif
        </form>
    </div>

    {{-- ─── RESULTS ────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-4">
        <div class="text-sm text-ink-500">
            {{ $entries->total() }} {{ Str::plural('entry', $entries->total()) }} found
        </div>
        <a href="{{ route('entries.create') }}" class="btn-primary">+ New Entry</a>
    </div>

    @forelse($entries as $entry)
        <div class="mb-3 animate-fade-up" style="animation-delay: {{ $loop->index * 30 }}ms">
            @include('entries._card', ['entry' => $entry, 'showYear' => true])
        </div>
    @empty
        <div class="card p-12 text-center">
            <div class="text-5xl mb-4">🔍</div>
            <div class="font-display text-xl text-ink-700 mb-2">Nothing found</div>
            <div class="text-sm text-ink-400">Try different search terms or filters.</div>
        </div>
    @endforelse

    {{-- Pagination --}}
    @if($entries->hasPages())
        <div class="mt-6">
            {{ $entries->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
