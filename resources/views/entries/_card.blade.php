{{-- Reusable entry card --}}
@php $compact = $compact ?? false; @endphp

<a href="{{ route('entries.show', $entry) }}"
   class="entry-card block {{ $compact ? 'py-3 px-4' : '' }}">
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-start gap-3 flex-1 min-w-0">
            {{-- Type icon --}}
            <div class="w-9 h-9 flex-shrink-0 flex items-center justify-center rounded-xl text-lg"
                 style="background: {{ $entry->type_meta['color'] }}18;">
                {{ $entry->type_meta['icon'] }}
            </div>

            <div class="flex-1 min-w-0">
                {{-- Header --}}
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="badge" style="background: {{ $entry->type_meta['color'] }}18; color: {{ $entry->type_meta['color'] }};">
                        {{ $entry->type_meta['label'] }}
                    </span>
                    @if($entry->is_starred)
                        <span class="text-yellow-400 text-xs">⭐</span>
                    @endif
                    @if($entry->mood_meta)
                        <span class="text-xs">{{ $entry->mood_meta['emoji'] }}</span>
                    @endif
                </div>

                {{-- Title --}}
                <div class="font-medium text-ink-900 mt-1 {{ $compact ? 'text-sm' : '' }}">
                    {{ $entry->title }}
                </div>

                @unless($compact)
                {{-- Body preview --}}
                @if($entry->body)
                    <div class="text-sm text-ink-500 mt-1 line-clamp-2">
                        {{ strip_tags($entry->body) }}
                    </div>
                @endif
                @endunless

                {{-- Meta row --}}
                <div class="flex items-center gap-3 mt-2 text-xs text-ink-400 flex-wrap">
                    <span>{{ $entry->entry_date->format('d M Y') }}</span>
                    @if($entry->location)
                        <span>📍 {{ $entry->location }}</span>
                    @endif
                    @if($entry->financialRecord)
                        <span class="font-semibold" style="color: {{ $entry->type_meta['color'] }};">
                            {{ number_format($entry->financialRecord->amount, 0) }} {{ $entry->financialRecord->currency }}
                            @if(in_array($entry->type, ['loan_given','loan_taken']) && $entry->financialRecord->status !== 'settled')
                                <span class="ml-1 px-1.5 py-0.5 bg-amber-100 text-amber-700 rounded-full">{{ ucfirst($entry->financialRecord->status) }}</span>
                            @endif
                        </span>
                    @endif
                    @if($entry->attachments_count ?? $entry->attachments->count())
                        <span>📎 {{ $entry->attachments_count ?? $entry->attachments->count() }}</span>
                    @endif
                </div>

                {{-- Tags --}}
                @if(!$compact && $entry->tags)
                    <div class="flex gap-1.5 flex-wrap mt-2">
                        @foreach($entry->tags as $tag)
                            <a href="{{ route('entries.index', ['tag' => $tag]) }}"
                               class="text-xs px-2 py-0.5 bg-forest-50 text-forest-700 rounded-full hover:bg-forest-100 transition-colors"
                               onclick="event.stopPropagation()">
                                #{{ $tag }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Year badge (for on-this-day and search results) --}}
        @if(($showYear ?? false) || $entry->entry_date->year !== now()->year)
            <div class="flex-shrink-0 text-xs font-bold text-ink-300 mt-1">
                {{ $entry->entry_date->year }}
            </div>
        @endif
    </div>
</a>
