@extends('layouts.app')
@section('title', 'Edit Entry')
@section('page-title', 'Edit Entry')

@section('content')
<div class="max-w-3xl mx-auto" x-data="entryForm()">

    <form action="{{ route('entries.update', $entry) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- ─── TYPE SELECTOR ─────────────────────────────────── --}}
        <div class="card p-5 mb-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Entry Type</label>
            <div class="grid grid-cols-4 md:grid-cols-6 gap-2">
                @foreach($entryTypes as $key => $meta)
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="{{ $key }}" class="sr-only"
                           {{ $entry->type == $key ? 'checked' : '' }}
                           x-model="type">
                    <div class="flex flex-col items-center gap-1 p-2 rounded-xl border-2 transition-all text-center"
                         :class="type === '{{ $key }}'
                            ? 'border-green-600 bg-green-50'
                            : 'border-yellow-100 hover:border-yellow-200 bg-white'">
                        <span class="text-xl">{{ $meta['icon'] }}</span>
                        <span class="text-xs font-medium text-gray-700 leading-tight">{{ $meta['label'] }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- ─── MAIN FIELDS ────────────────────────────────────── --}}
        <div class="card p-5 mb-5 space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Date</label>
                    <input type="date" name="entry_date"
                           value="{{ old('entry_date', $entry->entry_date->toDateString()) }}"
                           class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100" required>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $entry->title) }}"
                           class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Details</label>
                <textarea name="body" rows="7"
                          class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100 resize-none">{{ old('body', $entry->body) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">📍 Location</label>
                    <input type="text" name="location" value="{{ old('location', $entry->location) }}"
                           class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Mood</label>
                    <select name="mood" class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                        <option value="">How did you feel?</option>
                        @foreach($moods as $key => $meta)
                            <option value="{{ $key }}" {{ old('mood', $entry->mood) == $key ? 'selected' : '' }}>
                                {{ $meta['emoji'] }} {{ $meta['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Tags</label>
                <input type="text" name="tags"
                       value="{{ old('tags', implode(', ', $entry->tags ?? [])) }}"
                       placeholder="family, travel, work"
                       class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">👥 People Involved</label>
                <select name="contact_ids[]" multiple
                        class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100 h-24">
                    @foreach($contacts as $contact)
                        <option value="{{ $contact->id }}"
                            {{ in_array($contact->id, old('contact_ids', $entry->contact_ids ?? [])) ? 'selected' : '' }}>
                            {{ $contact->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Financial (if applicable) --}}
        @if($entry->financialRecord)
        <div class="card p-5 mb-5">
            <h3 class="font-display font-semibold text-gray-900 mb-3">💰 Financial Details</h3>
            <p class="text-sm text-gray-500 mb-4">
                Amount: <strong>{{ number_format($entry->financialRecord->amount, 2) }} {{ $entry->financialRecord->currency }}</strong>
                · Status: <strong>{{ ucfirst($entry->financialRecord->status) }}</strong>
            </p>
            <p class="text-xs text-gray-400">To update financial details, use the Finances section.</p>
        </div>
        @endif

        {{-- Existing attachments --}}
        @if($entry->attachments->count())
        <div class="card p-5 mb-5">
            <h3 class="font-display font-semibold text-gray-900 mb-3">📎 Current Attachments</h3>
            <div class="flex gap-3 flex-wrap">
                @foreach($entry->attachments as $attachment)
                <div class="flex items-center gap-2 px-3 py-2 bg-gray-50 rounded-xl border text-sm">
                    <span>{{ $attachment->file_type === 'image' ? '🖼️' : '📄' }}</span>
                    <span class="text-gray-700">{{ $attachment->original_name }}</span>
                    <form action="{{ route('attachments.destroy', $attachment) }}" method="POST"
                          onsubmit="return confirm('Delete this attachment?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs ml-1">✕</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Add more attachments --}}
        <div class="card p-5 mb-5">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">📎 Add More Attachments</label>
            <input type="file" name="attachments[]" multiple accept="image/*,.pdf,.mp3,.doc,.docx"
                   class="w-full bg-white border border-yellow-200 rounded-xl px-4 py-2 text-sm cursor-pointer">
        </div>

        {{-- Options --}}
        <div class="card p-5 mb-5">
            <div class="flex gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_private" value="0">
                    <input type="checkbox" name="is_private" value="1"
                           {{ old('is_private', $entry->is_private) ? 'checked' : '' }}
                           class="w-4 h-4 accent-green-700">
                    <span class="text-sm text-gray-700">🔒 Private</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_starred" value="0">
                    <input type="checkbox" name="is_starred" value="1"
                           {{ old('is_starred', $entry->is_starred) ? 'checked' : '' }}
                           class="w-4 h-4 accent-yellow-400">
                    <span class="text-sm text-gray-700">⭐ Starred</span>
                </label>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('entries.show', $entry) }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary px-8">Update Entry →</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function entryForm() {
    return {
        type: '{{ $entry->type }}',
        isFinancial() {
            return ['loan_given','loan_taken','sadaqah','purchase'].includes(this.type);
        }
    }
}
</script>
@endpush
