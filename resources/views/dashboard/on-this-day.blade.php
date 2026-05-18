@extends('layouts.app')

@section('title', __('app.on_this_day.title'))
@section('page-title', __('app.on_this_day.title'))

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- ─── HERO ────────────────────────────────────────────────── --}}
    <div class="card p-8 mb-8 text-center bg-gradient-to-br from-ink-900 to-forest-950 text-white">
        <div class="text-5xl mb-3">🕰️</div>

        <h1 class="text-3xl font-display font-semibold mb-2">
            {{ __('app.on_this_day.title') }}
        </h1>

        <p class="text-white/70 text-sm">
            {{ __('app.on_this_day.subtitle', ['date' => now()->format('d F')]) }}
        </p>
    </div>

    @forelse($entries as $entry)

    {{-- Year divider --}}
    @if($loop->first || $entry->entry_date->year !== $entries->items()[$loop->index - 1]->entry_date->year)

    <div class="flex items-center gap-4 my-6">
        <div class="flex-1 h-px bg-sand-200"></div>

        <div class="font-display font-bold text-2xl text-ink-300">
            {{ $entry->entry_date->year }}
        </div>

        <div class="text-xs text-ink-400">
            {{ __('app.dashboard.years_ago', ['count' => now()->year - $entry->entry_date->year]) }}
        </div>

        <div class="flex-1 h-px bg-sand-200"></div>
    </div>

    @endif

    <div class="mb-3 animate-fade-up" style="animation-delay: {{ $loop->index * 40 }}ms">
        @include('entries._card', ['entry' => $entry])
    </div>

    @empty

    <div class="card p-12 text-center">
        <div class="text-5xl mb-4">📖</div>

        <div class="font-display text-xl text-ink-700 mb-2">
            {{ __('app.on_this_day.no_memories') }}
        </div>

        <div class="text-sm text-ink-400 mb-5">
            {{ __('app.on_this_day.no_memories_hint') }}
        </div>

        <a href="{{ route('entries.create') }}" class="btn-primary">
            {{ __('app.on_this_day.record_today') }}
        </a>
    </div>

    @endforelse

    {{ $entries->links() }}

</div>
@endsection
