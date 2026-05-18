@extends('layouts.app')
@section('title', 'New Entry')
@section('page-title', 'New Entry')

@section('content')
<div class="max-w-3xl mx-auto" x-data="entryForm()">

    <form action="{{ route('entries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ─── TYPE SELECTOR ─────────────────────────────────── --}}
        <div class="card p-5 mb-5">
            <label class="label">Entry Type</label>
            <div class="grid grid-cols-4 md:grid-cols-6 gap-2">
                @foreach($entryTypes as $key => $meta)
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="{{ $key }}" class="sr-only"
                           {{ ($defaultType ?? 'activity') == $key ? 'checked' : '' }}
                           x-model="type">
                    <div class="flex flex-col items-center gap-1 p-2 rounded-xl border-2 transition-all text-center"
                         :class="type === '{{ $key }}'
                            ? 'border-forest-600 bg-forest-50'
                            : 'border-sand-200 hover:border-sand-300 bg-white'">
                        <span class="text-xl">{{ $meta['icon'] }}</span>
                        <span class="text-xs font-medium text-ink-700 leading-tight">{{ $meta['label'] }}</span>
                    </div>
                </label>
                @endforeach
            </div>
            @error('type') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- ─── MAIN FIELDS ────────────────────────────────────── --}}
        <div class="card p-5 mb-5 space-y-4">

            {{-- Date & Title --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="label">Date</label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', $defaultDate ?? today()->toDateString()) }}"
                           class="input" required>
                    @error('entry_date') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-span-2">
                    <label class="label">Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           placeholder="What's this about?"
                           class="input" required>
                    @error('title') <div class="text-red-500 text-xs mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Body --}}
            <div>
                <label class="label">Details</label>
                <textarea name="body" rows="6"
                          placeholder="Write everything you want to remember — the more detail, the better. You'll thank yourself in 10 years."
                          class="input resize-none">{{ old('body') }}</textarea>
            </div>

            {{-- Location & Mood --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">📍 Location</label>
                    <input type="text" name="location" value="{{ old('location') }}"
                           placeholder="City, place, or address"
                           class="input">
                </div>
                <div>
                    <label class="label">Mood</label>
                    <select name="mood" class="input">
                        <option value="">How did you feel?</option>
                        @foreach($moods as $key => $meta)
                            <option value="{{ $key }}" {{ old('mood') == $key ? 'selected' : '' }}>
                                {{ $meta['emoji'] }} {{ $meta['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Tags --}}
            <div>
                <label class="label">Tags</label>
                <input type="text" name="tags" value="{{ old('tags') }}"
                       placeholder="family, travel, work (comma-separated)"
                       class="input">
                <div class="text-xs text-ink-400 mt-1">Separate tags with commas. e.g. family, travel, riyadh</div>
            </div>

            {{-- Contacts --}}
            <div>
                <label class="label">👥 People Involved</label>
                <select name="contact_ids[]" multiple class="input h-24">
                    @foreach($contacts as $contact)
                        <option value="{{ $contact->id }}"
                            {{ in_array($contact->id, old('contact_ids', [])) ? 'selected' : '' }}>
                            {{ $contact->name }} @if($contact->relationship)({{ $contact->relationship }})@endif
                        </option>
                    @endforeach
                </select>
                <div class="text-xs text-ink-400 mt-1">Hold Ctrl/Cmd to select multiple people.</div>
            </div>

        </div>

        {{-- ─── FINANCIAL FIELDS ──────────────────────────────── --}}
        <div class="card p-5 mb-5" x-show="isFinancial()" x-transition>
            <h3 class="font-display font-semibold text-ink-900 mb-4">💰 Financial Details</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Amount</label>
                    <input type="number" name="amount" value="{{ old('amount') }}"
                           step="0.01" min="0" placeholder="0.00"
                           class="input">
                </div>
                <div>
                    <label class="label">Currency</label>
                    <select name="currency" class="input">
                        @foreach($currencies as $cur)
                            <option value="{{ $cur }}" {{ (old('currency', 'SAR') == $cur) ? 'selected' : '' }}>
                                {{ $cur }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Direction</label>
                    <select name="direction" class="input" x-model="direction">
                        <option value="loan_given">Loan Given (I gave money)</option>
                        <option value="loan_taken">Loan Taken (I borrowed)</option>
                        <option value="sadaqah">Sadaqah / Donation</option>
                    </select>
                </div>
                <div>
                    <label class="label">Person / Organization</label>
                    <input type="text" name="person_name" value="{{ old('person_name') }}"
                           placeholder="Name of person or org"
                           class="input">
                </div>
                <div class="col-span-2">
                    <label class="label">Purpose</label>
                    <input type="text" name="purpose" value="{{ old('purpose') }}"
                           placeholder="What was this for?"
                           class="input">
                </div>
                <div x-show="direction === 'loan_given' || direction === 'loan_taken'">
                    <label class="label">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" class="input">
                </div>
                <div x-show="direction === 'loan_given' || direction === 'loan_taken'">
                    <label class="label">Related Contact</label>
                    <select name="contact_id" class="input">
                        <option value="">Select contact…</option>
                        @foreach($contacts as $contact)
                            <option value="{{ $contact->id }}" {{ old('contact_id') == $contact->id ? 'selected' : '' }}>
                                {{ $contact->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- ─── ATTACHMENTS ────────────────────────────────────── --}}
        <div class="card p-5 mb-5">
            <label class="label">📎 Attachments (photos, PDFs, voice notes)</label>
            <input type="file" name="attachments[]" multiple accept="image/*,.pdf,.mp3,.doc,.docx"
                   class="input py-2 cursor-pointer">
            <div class="text-xs text-ink-400 mt-1">Max 10 files, 20MB each. Images, PDFs, audio, documents.</div>
        </div>

        {{-- ─── OPTIONS ────────────────────────────────────────── --}}
        <div class="card p-5 mb-5">
            <h3 class="font-display font-semibold text-ink-900 mb-4">Options</h3>
            <div class="grid grid-cols-2 gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_private" value="0">
                    <input type="checkbox" name="is_private" value="1"
                           {{ old('is_private', true) ? 'checked' : '' }}
                           class="w-4 h-4 accent-forest-700">
                    <span class="text-sm text-ink-700">🔒 Private entry</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_starred" value="0">
                    <input type="checkbox" name="is_starred" value="1"
                           {{ old('is_starred') ? 'checked' : '' }}
                           class="w-4 h-4 accent-yellow-400">
                    <span class="text-sm text-ink-700">⭐ Star this entry</span>
                </label>
                <div class="col-span-2">
                    <label class="label">🔔 Remind Me On</label>
                    <input type="date" name="remind_on" value="{{ old('remind_on') }}"
                           min="{{ today()->addDay()->toDateString() }}"
                           class="input">
                    <div class="text-xs text-ink-400 mt-1">Get an email reminder on this date.</div>
                </div>
            </div>
        </div>

        {{-- ─── SUBMIT ─────────────────────────────────────────── --}}
        <div class="flex gap-3 justify-end">
            <a href="{{ route('entries.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary px-8">Save Entry →</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function entryForm() {
    return {
        type: '{{ $defaultType ?? "activity" }}',
        direction: 'loan_given',
        isFinancial() {
            return ['loan_given', 'loan_taken', 'sadaqah', 'purchase'].includes(this.type);
        }
    }
}
</script>
@endpush
