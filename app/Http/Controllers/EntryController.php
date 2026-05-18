<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Contact;
use App\Models\Entry;
use App\Models\FinancialRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EntryController extends Controller
{
    // ─── LIST / SEARCH ───────────────────────────────────────────
    public function index(Request $request): View
    {
        $user  = Auth::user();
        $query = Entry::forUser($user->id)->with(['financialRecord', 'attachments']);

        // Search
        if ($search = $request->get('q')) {
            $query->search($search);
        }

        // Filters
        if ($type = $request->get('type')) {
            $query->ofType($type);
        }

        if ($year = $request->get('year')) {
            $query->inYear((int) $year);
        }

        if ($month = $request->get('month')) {
            $query->inMonth((int) ($request->get('year') ?? now()->year), (int) $month);
        }

        if ($date = $request->get('date')) {
            $query->onDate($date);
        }

        if ($mood = $request->get('mood')) {
            $query->where('mood', $mood);
        }

        if ($tag = $request->get('tag')) {
            $query->whereJsonContains('tags', $tag);
        }

        if ($contactId = $request->get('contact_id')) {
            $query->whereJsonContains('contact_ids', (int) $contactId);
        }

        if ($location = $request->get('location')) {
            $query->where('location', 'LIKE', "%{$location}%");
        }

        if ($request->get('starred')) {
            $query->starred();
        }

        // Sort
        $sort = $request->get('sort', 'entry_date');
        $dir  = $request->get('dir', 'desc');
        $query->orderBy($sort, $dir);

        $entries  = $query->paginate(15)->withQueryString();
        $contacts = Contact::where('user_id', $user->id)->orderBy('name')->get();

        // Years for filter
        $availableYears = Entry::forUser($user->id)
            ->selectRaw('YEAR(entry_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $entryTypes = config('app.ledger.entry_types');
        $moods      = config('app.ledger.moods');

        return view('entries.index', compact(
            'entries', 'contacts', 'availableYears', 'entryTypes', 'moods'
        ));
    }

    // ─── CREATE ──────────────────────────────────────────────────
    public function create(Request $request): View
    {
        $user       = Auth::user();
        $contacts   = Contact::where('user_id', $user->id)->orderBy('name')->get();
        $entryTypes = config('app.ledger.entry_types');
        $moods      = config('app.ledger.moods');
        $currencies = config('app.ledger.currencies');
        $defaultDate = $request->get('date', today()->toDateString());
        $defaultType = $request->get('type', 'activity');

        return view('entries.create', compact(
            'contacts', 'entryTypes', 'moods', 'currencies', 'defaultDate', 'defaultType'
        ));
    }

    // ─── STORE ───────────────────────────────────────────────────
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'entry_date'    => 'required|date',
            'type'          => 'required|in:'.implode(',', array_keys(config('app.ledger.entry_types'))),
            'title'         => 'required|string|max:255',
            'body'          => 'nullable|string',
            'location'      => 'nullable|string|max:255',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'mood'          => 'nullable|in:'.implode(',', array_keys(config('app.ledger.moods'))),
            'tags'          => 'nullable|string',
            'contact_ids'   => 'nullable|array',
            'contact_ids.*' => 'exists:contacts,id',
            'is_private'    => 'boolean',
            'is_starred'    => 'boolean',
            'remind_on'     => 'nullable|date|after:today',
            // Financial fields
            'amount'        => 'nullable|numeric|min:0',
            'currency'      => 'nullable|string|max:10',
            'direction'     => 'nullable|in:loan_given,loan_taken,sadaqah',
            'person_name'   => 'nullable|string|max:255',
            'purpose'       => 'nullable|string|max:500',
            'due_date'      => 'nullable|date',
            'contact_id'    => 'nullable|exists:contacts,id',
            // Attachments
            'attachments'   => 'nullable|array|max:10',
            'attachments.*' => 'file|max:20480|mimes:jpg,jpeg,png,gif,webp,pdf,mp3,mp4,doc,docx,xls,xlsx',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = Auth::user();

            // Process tags
            $tags = [];
            if (!empty($validated['tags'])) {
                $tags = array_filter(array_map('trim', explode(',', $validated['tags'])));
            }

            $entry = Entry::create([
                'user_id'     => $user->id,
                'entry_date'  => $validated['entry_date'],
                'type'        => $validated['type'],
                'title'       => $validated['title'],
                'body'        => $validated['body'] ?? null,
                'location'    => $validated['location'] ?? null,
                'latitude'    => $validated['latitude'] ?? null,
                'longitude'   => $validated['longitude'] ?? null,
                'mood'        => $validated['mood'] ?? null,
                'tags'        => $tags,
                'contact_ids' => $validated['contact_ids'] ?? [],
                'is_private'  => $request->boolean('is_private', true),
                'is_starred'  => $request->boolean('is_starred', false),
                'remind_on'   => $validated['remind_on'] ?? null,
            ]);

            // Financial record
            if (!empty($validated['amount']) && in_array($validated['type'], ['loan_given', 'loan_taken', 'sadaqah', 'purchase'])) {
                FinancialRecord::create([
                    'entry_id'    => $entry->id,
                    'user_id'     => $user->id,
                    'contact_id'  => $validated['contact_id'] ?? null,
                    'amount'      => $validated['amount'],
                    'currency'    => $validated['currency'] ?? 'SAR',
                    'direction'   => $validated['direction'] ?? $validated['type'],
                    'person_name' => $validated['person_name'] ?? null,
                    'purpose'     => $validated['purpose'] ?? null,
                    'status'      => 'pending',
                    'due_date'    => $validated['due_date'] ?? null,
                ]);
            }

            // Handle attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $stored = $file->store("entries/{$entry->id}", 'attachments');
                    Attachment::create([
                        'entry_id'      => $entry->id,
                        'user_id'       => $user->id,
                        'original_name' => $file->getClientOriginalName(),
                        'stored_name'   => basename($stored),
                        'file_path'     => $stored,
                        'disk'          => 'attachments',
                        'mime_type'     => $file->getMimeType(),
                        'file_type'     => $this->resolveFileType($file->getMimeType()),
                        'file_size'     => $file->getSize(),
                    ]);
                }
            }
        });

        return redirect()->route('entries.index')
            ->with('success', 'Entry saved successfully!');
    }

    // ─── SHOW ────────────────────────────────────────────────────
    public function show(Entry $entry): View
    {
        $this->authorize('view', $entry);
        $entry->load(['financialRecord.contact', 'attachments']);

        $contacts = Contact::whereIn('id', $entry->contact_ids ?? [])
            ->get()
            ->keyBy('id');

        return view('entries.show', compact('entry', 'contacts'));
    }

    // ─── EDIT ────────────────────────────────────────────────────
    public function edit(Entry $entry): View
    {
        $this->authorize('update', $entry);
        $entry->load(['financialRecord', 'attachments']);

        $user       = Auth::user();
        $contacts   = Contact::where('user_id', $user->id)->orderBy('name')->get();
        $entryTypes = config('app.ledger.entry_types');
        $moods      = config('app.ledger.moods');
        $currencies = config('app.ledger.currencies');

        return view('entries.edit', compact('entry', 'contacts', 'entryTypes', 'moods', 'currencies'));
    }

    // ─── UPDATE ──────────────────────────────────────────────────
    public function update(Request $request, Entry $entry): RedirectResponse
    {
        $this->authorize('update', $entry);
        // (same validation as store, then update)
        $validated = $request->validate([
            'entry_date'  => 'required|date',
            'type'        => 'required|in:'.implode(',', array_keys(config('app.ledger.entry_types'))),
            'title'       => 'required|string|max:255',
            'body'        => 'nullable|string',
            'location'    => 'nullable|string|max:255',
            'mood'        => 'nullable|in:'.implode(',', array_keys(config('app.ledger.moods'))),
            'tags'        => 'nullable|string',
            'contact_ids' => 'nullable|array',
            'is_private'  => 'boolean',
            'is_starred'  => 'boolean',
            'remind_on'   => 'nullable|date',
        ]);

        $tags = [];
        if (!empty($validated['tags'])) {
            $tags = array_filter(array_map('trim', explode(',', $validated['tags'])));
        }

        $entry->update(array_merge($validated, [
            'tags'        => $tags,
            'contact_ids' => $validated['contact_ids'] ?? [],
            'is_private'  => $request->boolean('is_private', true),
            'is_starred'  => $request->boolean('is_starred', false),
        ]));

        return redirect()->route('entries.show', $entry)
            ->with('success', 'Entry updated!');
    }

    // ─── DELETE ──────────────────────────────────────────────────
    public function destroy(Entry $entry): RedirectResponse
    {
        $this->authorize('delete', $entry);
        $entry->attachments->each(fn($a) => $a->delete());
        $entry->delete();

        return redirect()->route('entries.index')
            ->with('success', 'Entry deleted.');
    }

    // ─── TOGGLE STAR ─────────────────────────────────────────────
    public function toggleStar(Entry $entry)
    {
        $this->authorize('update', $entry);
        $entry->update(['is_starred' => !$entry->is_starred]);
        return back()->with('success', $entry->is_starred ? 'Entry starred!' : 'Star removed.');
    }

    // ─── HELPER ──────────────────────────────────────────────────
    private function resolveFileType(string $mime): string
    {
        if (str_starts_with($mime, 'image/'))       return 'image';
        if ($mime === 'application/pdf')            return 'pdf';
        if (str_starts_with($mime, 'audio/'))       return 'audio';
        if (str_starts_with($mime, 'video/'))       return 'video';
        return 'document';
    }
}
