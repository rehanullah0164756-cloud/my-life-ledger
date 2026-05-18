@extends('layouts.app')

@section('title', __('app.contacts.title'))
@section('page-title', __('app.contacts.title'))

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div class="text-sm text-ink-500">
            {{ __('app.contacts.contact_count', ['count' => $contacts->total()]) }}
        </div>

        <button x-data
                @click="$dispatch('open-add-contact')"
                class="btn-primary">

            {{ __('app.contacts.add_contact') }}
        </button>
    </div>

    {{-- ─── CONTACTS GRID ───────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

        @forelse($contacts as $contact)

        <a href="{{ route('contacts.show', $contact) }}"
           class="card p-5 hover:shadow-lg hover:border-sand-300 transition-all duration-200 block">

            <div class="flex items-center gap-4">

                <img src="{{ $contact->avatar_url }}"
                     class="w-12 h-12 rounded-full flex-shrink-0"
                     alt="">

                <div class="flex-1 min-w-0">

                    <div class="font-semibold text-ink-900">
                        {{ $contact->name }}
                    </div>

                    @if($contact->relationship)
                        <div class="text-xs text-ink-400 capitalize">
                            {{ __('app.contacts.' . $contact->relationship) }}
                        </div>
                    @endif

                    @if($contact->phone)
                        <div class="text-xs text-ink-400 mt-0.5">
                            {{ $contact->phone }}
                        </div>
                    @endif
                </div>

                <span class="text-ink-300 text-lg">→</span>
            </div>

            @if($contact->notes)
                <div class="mt-3 text-xs text-ink-500 line-clamp-2 border-t border-sand-100 pt-3">
                    {{ $contact->notes }}
                </div>
            @endif

        </a>

        @empty

        <div class="col-span-3 card p-12 text-center">

            <div class="text-4xl mb-3">👥</div>

            <div class="font-display text-xl text-ink-700 mb-2">
                {{ __('app.contacts.no_contacts') }}
            </div>

            <div class="text-sm text-ink-400">
                {{ __('app.contacts.no_contacts_hint') }}
            </div>

        </div>

        @endforelse

    </div>

    {{ $contacts->links() }}

    {{-- ─── ADD CONTACT MODAL ──────────────────────────────────── --}}
    <div x-data="{ open: false }"
         @open-add-contact.window="open = true"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4">

        <div class="absolute inset-0 bg-black/50" @click="open=false"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6"
             x-transition>

            <h2 class="font-display font-semibold text-xl text-ink-900 mb-5">
                {{ __('app.contacts.add_contact') }}
            </h2>

            <form action="{{ route('contacts.store') }}"
                  method="POST"
                  class="space-y-4">

                @csrf

                <div>
                    <label class="label">
                        {{ __('app.contacts.full_name') }} *
                    </label>

                    <input type="text"
                           name="name"
                           class="input"
                           required
                           placeholder="{{ __('app.contacts.name_placeholder') }}">
                </div>

                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="label">
                            {{ __('app.contacts.relationship') }}
                        </label>

                        <select name="relationship" class="input">

                            <option value="">
                                {{ __('app.contacts.select_relation') }}
                            </option>

                            <option value="family">
                                {{ __('app.contacts.family') }}
                            </option>

                            <option value="friend">
                                {{ __('app.contacts.friend') }}
                            </option>

                            <option value="colleague">
                                {{ __('app.contacts.colleague') }}
                            </option>

                            <option value="business">
                                {{ __('app.contacts.business') }}
                            </option>

                            <option value="community">
                                {{ __('app.contacts.community') }}
                            </option>

                            <option value="other">
                                {{ __('app.contacts.other') }}
                            </option>

                        </select>
                    </div>

                    <div>
                        <label class="label">
                            {{ __('app.phone') }}
                        </label>

                        <input type="tel"
                               name="phone"
                               class="input"
                               placeholder="{{ __('app.contacts.phone_placeholder') }}">
                    </div>

                </div>

                <div>
                    <label class="label">
                        {{ __('app.email') }}
                    </label>

                    <input type="email"
                           name="email"
                           class="input"
                           placeholder="email@example.com">
                </div>

                <div>
                    <label class="label">
                        {{ __('app.notes') }}
                    </label>

                    <textarea name="notes"
                              rows="2"
                              class="input resize-none"
                              placeholder="{{ __('app.contacts.notes_placeholder') }}"></textarea>
                </div>

                <div class="flex gap-3 pt-2">

                    <button type="button"
                            @click="open=false"
                            class="btn-secondary flex-1">

                        {{ __('app.cancel') }}
                    </button>

                    <button type="submit"
                            class="btn-primary flex-1">

                        {{ __('app.contacts.save_contact') }}
                    </button>

                </div>
            </form>
        </div>
    </div>

</div>
@endsection
