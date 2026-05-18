@extends('layouts.app')

@section('title', $contact->name)
@section('page-title', $contact->name)

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- ─── CONTACT HEADER ─────────────────────────────────────── --}}
    <div class="card p-6 mb-6">

        <div class="flex items-start justify-between gap-4">

            <div class="flex items-center gap-5">

                <img src="{{ $contact->avatar_url }}"
                     class="w-16 h-16 rounded-2xl"
                     alt="">

                <div>

                    <h1 class="text-2xl font-display font-semibold text-ink-900">
                        {{ $contact->name }}
                    </h1>

                    @if($contact->relationship)
                        <div class="text-sm text-ink-400 capitalize mt-0.5">
                            {{ __('app.contacts.' . $contact->relationship) }}
                        </div>
                    @endif

                    <div class="flex gap-4 mt-2 text-sm text-ink-500">

                        @if($contact->phone)
                            <span>📞 {{ $contact->phone }}</span>
                        @endif

                        @if($contact->email)
                            <span>✉️ {{ $contact->email }}</span>
                        @endif

                    </div>

                    @if($contact->notes)
                        <div class="text-sm text-ink-500 mt-2 italic">
                            {{ $contact->notes }}
                        </div>
                    @endif

                </div>
            </div>

            {{-- Edit / Delete --}}
            <div class="flex gap-2" x-data="{ editOpen: false }">

                <button @click="editOpen=!editOpen"
                        class="btn-secondary text-xs">

                    ✏️ {{ __('app.edit') }}
                </button>

                <form action="{{ route('contacts.destroy', $contact) }}"
                      method="POST"
                      onsubmit="return confirm('{{ __('app.contacts.delete_confirm', ['name' => $contact->name]) }}')">

                    @csrf
                    @method('DELETE')

                    <button class="btn-secondary text-xs text-red-500 border-red-200 hover:bg-red-50">
                        🗑️
                    </button>
                </form>

                {{-- Edit Form --}}
                <div x-show="editOpen"
                     x-transition
                     class="absolute right-6 top-40 z-20 bg-white rounded-2xl shadow-2xl border border-sand-200 p-5 w-80">

                    <h3 class="font-display font-semibold mb-4">
                        {{ __('app.edit') }} {{ __('app.contacts.title') }}
                    </h3>

                    <form action="{{ route('contacts.update', $contact) }}"
                          method="POST"
                          class="space-y-3">

                        @csrf
                        @method('PATCH')

                        <input type="text"
                               name="name"
                               value="{{ $contact->name }}"
                               class="input"
                               required>

                        <select name="relationship" class="input">

                            @foreach(['family','friend','colleague','business','community','other'] as $rel)

                                <option value="{{ $rel }}"
                                    {{ $contact->relationship == $rel ? 'selected' : '' }}>

                                    {{ __('app.contacts.' . $rel) }}

                                </option>

                            @endforeach

                        </select>

                        <input type="tel"
                               name="phone"
                               value="{{ $contact->phone }}"
                               class="input"
                               placeholder="{{ __('app.phone') }}">

                        <input type="email"
                               name="email"
                               value="{{ $contact->email }}"
                               class="input"
                               placeholder="{{ __('app.email') }}">

                        <textarea name="notes"
                                  rows="2"
                                  class="input resize-none">{{ $contact->notes }}</textarea>

                        <div class="flex gap-2">

                            <button type="button"
                                    @click="editOpen=false"
                                    class="btn-secondary flex-1 text-xs">

                                {{ __('app.cancel') }}
                            </button>

                            <button type="submit"
                                    class="btn-primary flex-1 text-xs">

                                {{ __('app.save') }}
                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ─── FINANCIAL SUMMARY ──────────────────────────────── --}}
        @if($financialSummary['loans_given'] || $financialSummary['loans_taken'] || $financialSummary['sadaqah'])

        <div class="grid grid-cols-3 gap-4 mt-5 pt-5 border-t border-sand-100">

            @if($financialSummary['loans_given'])
            <div class="text-center p-3 bg-forest-50 rounded-xl">

                <div class="text-lg font-display font-bold text-forest-700">
                    {{ number_format($financialSummary['loans_given'], 0) }} SAR
                </div>

                <div class="text-xs text-ink-400">
                    {{ __('app.contacts.loans_given_to') }}
                </div>
            </div>
            @endif

            @if($financialSummary['loans_taken'])
            <div class="text-center p-3 bg-red-50 rounded-xl">

                <div class="text-lg font-display font-bold text-red-600">
                    {{ number_format($financialSummary['loans_taken'], 0) }} SAR
                </div>

                <div class="text-xs text-ink-400">
                    {{ __('app.contacts.loans_from') }}
                </div>
            </div>
            @endif

            @if($financialSummary['sadaqah'])
            <div class="text-center p-3 bg-emerald-50 rounded-xl">

                <div class="text-lg font-display font-bold text-emerald-600">
                    {{ number_format($financialSummary['sadaqah'], 0) }} SAR
                </div>

                <div class="text-xs text-ink-400">
                    {{ __('app.contacts.sadaqah_given') }}
                </div>
            </div>
            @endif

        </div>
        @endif
    </div>

    {{-- ─── ENTRIES INVOLVING THIS PERSON ──────────────────────── --}}
    <div class="flex items-center justify-between mb-4">

        <h2 class="font-display font-semibold text-ink-900">
            {{ __('app.contacts.entries_with', [
                'name' => $contact->name,
                'count' => $entries->total()
            ]) }}
        </h2>

        <a href="{{ route('entries.create') }}"
           class="btn-primary text-xs">

            {{ __('app.contacts.new_entry') }}
        </a>
    </div>

    @forelse($entries as $entry)

        <div class="mb-3">
            @include('entries._card', ['entry' => $entry, 'showYear' => true])
        </div>

    @empty

        <div class="card p-10 text-center">

            <div class="text-3xl mb-2">📖</div>

            <div class="text-ink-500 text-sm">
                {{ __('app.contacts.no_entries', ['name' => $contact->name]) }}
            </div>

        </div>

    @endforelse

    {{ $entries->links() }}

</div>
@endsection
