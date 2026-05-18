@extends('layouts.app')
@section('title', $entry->title)
@section('page-title', 'Entry Details')

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- ─── HEADER ─────────────────────────────────────────────── --}}
    <div class="card p-6 mb-5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4 flex-1">
                {{-- Type icon --}}
                <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center rounded-2xl text-2xl"
                     style="background: {{ $entry->type_meta['color'] }}18;">
                    {{ $entry->type_meta['icon'] }}
                </div>
                <div>
                    {{-- Badges --}}
                    <div class="flex items-center gap-2 flex-wrap mb-2">
                        <span class="badge" style="background: {{ $entry->type_meta['color'] }}18; color: {{ $entry->type_meta['color'] }};">
                            {{ $entry->type_meta['label'] }}
                        </span>
                        @if($entry->mood_meta)
                            <span class="badge bg-sand-100 text-ink-600">
                                {{ $entry->mood_meta['emoji'] }} {{ $entry->mood_meta['label'] }}
                            </span>
                        @endif
                        @if($entry->is_starred)
                            <span class="badge bg-yellow-50 text-yellow-600">⭐ Starred</span>
                        @endif
                        @if($entry->is_private)
                            <span class="badge bg-gray-100 text-gray-500">🔒 Private</span>
                        @endif
                    </div>

                    <h1 class="text-2xl font-display font-semibold text-ink-900">{{ $entry->title }}</h1>

                    <div class="flex items-center gap-4 mt-2 text-sm text-ink-400">
                        <span>📅 {{ $entry->entry_date->format('l, d F Y') }}</span>
                        @if($entry->location)
                            <span>📍 {{ $entry->location }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2 flex-shrink-0">
                <form action="{{ route('entries.star', $entry) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="p-2 rounded-xl text-sm hover:bg-sand-100 transition-colors"
                            title="{{ $entry->is_starred ? 'Unstar' : 'Star' }}">
                        {{ $entry->is_starred ? '⭐' : '☆' }}
                    </button>
                </form>
                <a href="{{ route('entries.edit', $entry) }}"
                   class="p-2 rounded-xl text-sm hover:bg-sand-100 transition-colors" title="Edit">✏️</a>
                <form action="{{ route('entries.destroy', $entry) }}" method="POST"
                      onsubmit="return confirm('Delete this entry? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button class="p-2 rounded-xl text-sm hover:bg-red-50 text-red-500 transition-colors" title="Delete">🗑️</button>
                </form>
            </div>
        </div>
    </div>

    {{-- ─── BODY ───────────────────────────────────────────────── --}}
    @if($entry->body)
    <div class="card p-6 mb-5">
        <div class="prose max-w-none text-ink-800 leading-relaxed whitespace-pre-wrap font-body">{{ $entry->body }}</div>
    </div>
    @endif

    {{-- ─── FINANCIAL DETAILS ──────────────────────────────────── --}}
    @if($entry->financialRecord)
    @php $fr = $entry->financialRecord; @endphp
    <div class="card p-6 mb-5">
        <h3 class="font-display font-semibold text-ink-900 mb-4">💰 Financial Details</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <div class="label">Amount</div>
                <div class="text-2xl font-display font-bold text-ink-900">
                    {{ number_format($fr->amount, 2) }} {{ $fr->currency }}
                </div>
            </div>
            <div>
                <div class="label">Status</div>
                <span class="badge text-sm px-3 py-1
                    {{ $fr->status === 'settled' ? 'bg-green-50 text-green-700' :
                       ($fr->status === 'partial' ? 'bg-yellow-50 text-yellow-700' : 'bg-red-50 text-red-700') }}">
                    {{ ucfirst($fr->status) }}
                </span>
            </div>
            @if($fr->person_name)
            <div>
                <div class="label">Person / Organization</div>
                <div>{{ $fr->person_name }}</div>
            </div>
            @endif
            @if($fr->purpose)
            <div>
                <div class="label">Purpose</div>
                <div>{{ $fr->purpose }}</div>
            </div>
            @endif
            @if($fr->due_date)
            <div>
                <div class="label">Due Date</div>
                <div class="{{ $fr->is_overdue ? 'text-red-600 font-semibold' : '' }}">
                    {{ $fr->due_date->format('d M Y') }}
                    {{ $fr->is_overdue ? '⚠️ Overdue' : '' }}
                </div>
            </div>
            @endif
            @if($fr->amount_paid > 0)
            <div>
                <div class="label">Amount Paid</div>
                <div class="text-green-600">{{ number_format($fr->amount_paid, 2) }} {{ $fr->currency }}</div>
            </div>
            <div>
                <div class="label">Balance Remaining</div>
                <div class="font-semibold">{{ number_format($fr->balance, 2) }} {{ $fr->currency }}</div>
            </div>
            @endif
            @if($fr->settled_at)
            <div>
                <div class="label">Settled On</div>
                <div>{{ $fr->settled_at->format('d M Y') }}</div>
            </div>
            @endif
            @if($fr->settlement_notes)
            <div class="col-span-2">
                <div class="label">Settlement Notes</div>
                <div>{{ $fr->settlement_notes }}</div>
            </div>
            @endif
        </div>

        {{-- Settle button (for loans) --}}
        @if(in_array($fr->direction, ['loan_given', 'loan_taken']) && $fr->status !== 'settled')
        <div class="mt-4 pt-4 border-t border-sand-100" x-data="{ open: false }">
            <button @click="open=!open" class="btn-primary text-xs">💰 Record Payment</button>
            <div x-show="open" x-transition class="mt-3 p-4 bg-sand-50 rounded-xl">
                <form action="{{ route('loans.settle', $fr) }}" method="POST" class="grid grid-cols-3 gap-3">
                    @csrf @method('PATCH')
                    <div>
                        <label class="label">Amount Paid</label>
                        <input type="number" name="amount_paid" step="0.01" min="0.01"
                               max="{{ $fr->balance }}" placeholder="{{ $fr->balance }}"
                               class="input" required>
                    </div>
                    <div>
                        <label class="label">Date</label>
                        <input type="date" name="settled_at" value="{{ today()->toDateString() }}"
                               class="input" required>
                    </div>
                    <div>
                        <label class="label">Notes</label>
                        <input type="text" name="settlement_notes" placeholder="Optional note" class="input">
                    </div>
                    <div class="col-span-3">
                        <button type="submit" class="btn-primary">Save Payment</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- ─── PEOPLE ──────────────────────────────────────────────── --}}
    @if($contacts->count())
    <div class="card p-5 mb-5">
        <h3 class="font-display font-semibold text-ink-900 mb-3">👥 People Involved</h3>
        <div class="flex gap-3 flex-wrap">
            @foreach($contacts as $contact)
            <a href="{{ route('contacts.show', $contact) }}"
               class="flex items-center gap-2 px-3 py-2 bg-sand-50 rounded-xl hover:bg-sand-100 transition-colors">
                <img src="{{ $contact->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                <div>
                    <div class="text-sm font-medium text-ink-800">{{ $contact->name }}</div>
                    @if($contact->relationship)
                        <div class="text-xs text-ink-400">{{ $contact->relationship }}</div>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ─── TAGS ───────────────────────────────────────────────── --}}
    @if($entry->tags)
    <div class="card p-5 mb-5">
        <h3 class="font-display font-semibold text-ink-900 mb-3">🏷️ Tags</h3>
        <div class="flex gap-2 flex-wrap">
            @foreach($entry->tags as $tag)
            <a href="{{ route('entries.index', ['tag' => $tag]) }}"
               class="px-3 py-1.5 bg-forest-50 text-forest-700 rounded-full text-sm hover:bg-forest-100 transition-colors">
                #{{ $tag }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ─── ATTACHMENTS ────────────────────────────────────────── --}}
    @if($entry->attachments->count())
    <div class="card p-5 mb-5">
        <h3 class="font-display font-semibold text-ink-900 mb-3">📎 Attachments</h3>
        <div class="grid grid-cols-3 gap-3">
            @foreach($entry->attachments as $attachment)
            <div class="relative group rounded-xl overflow-hidden border border-sand-200">
                @if($attachment->isImage())
                    <img src="{{ $attachment->url }}" alt="{{ $attachment->original_name }}"
                         class="w-full h-28 object-cover">
                @else
                    <div class="flex flex-col items-center justify-center h-28 bg-sand-50 text-3xl">
                        {{ $attachment->file_type === 'pdf' ? '📄' : ($attachment->file_type === 'audio' ? '🎵' : '📁') }}
                        <div class="text-xs text-ink-500 mt-1 text-center px-2 leading-tight">{{ $attachment->original_name }}</div>
                    </div>
                @endif
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                    <a href="{{ $attachment->url }}" target="_blank"
                       class="text-white text-xs bg-white/20 px-2 py-1 rounded-lg hover:bg-white/30">
                        View
                    </a>
                    <form action="{{ route('attachments.destroy', $attachment) }}" method="POST"
                          onsubmit="return confirm('Delete attachment?')">
                        @csrf @method('DELETE')
                        <button class="text-white text-xs bg-red-500/60 px-2 py-1 rounded-lg hover:bg-red-500/80">
                            Delete
                        </button>
                    </form>
                </div>
                <div class="p-2 text-xs text-ink-400">{{ $attachment->file_size_human }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ─── BACK NAVIGATION ─────────────────────────────────────── --}}
    <div class="flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="btn-secondary">← Back</a>
        <a href="{{ route('entries.edit', $entry) }}" class="btn-primary">Edit Entry</a>
    </div>
</div>
@endsection
