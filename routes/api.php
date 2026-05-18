<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Entry;
use App\Models\Contact;

Route::middleware(['auth:sanctum'])->group(function () {

    // Get authenticated user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Quick entry search (for autocomplete/AJAX)
    Route::get('/entries/search', function (Request $request) {
        $term    = $request->get('q', '');
        $entries = Entry::forUser(auth()->id())
            ->search($term)
            ->select('id', 'title', 'entry_date', 'type', 'location')
            ->orderByDesc('entry_date')
            ->limit(10)
            ->get()
            ->map(fn($e) => [
                'id'    => $e->id,
                'title' => $e->title,
                'date'  => $e->entry_date->format('d M Y'),
                'type'  => $e->type,
                'icon'  => config("app.ledger.entry_types.{$e->type}.icon", '📝'),
            ]);
        return response()->json($entries);
    });

    // Contacts list for AJAX (entry form)
    Route::get('/contacts', function (Request $request) {
        $contacts = Contact::where('user_id', auth()->id())
            ->when($request->get('q'), fn($q, $term) => $q->where('name', 'LIKE', "%{$term}%"))
            ->select('id', 'name', 'relationship', 'phone')
            ->orderBy('name')
            ->limit(20)
            ->get();
        return response()->json($contacts);
    });

    // Calendar data: entries grouped by date (for calendar view)
    Route::get('/calendar/{year}/{month}', function (int $year, int $month) {
        $entries = Entry::forUser(auth()->id())
            ->inMonth($year, $month)
            ->selectRaw('entry_date, COUNT(*) as count, GROUP_CONCAT(type) as types')
            ->groupBy('entry_date')
            ->get()
            ->mapWithKeys(fn($row) => [
                $row->entry_date->format('Y-m-d') => [
                    'count' => $row->count,
                    'types' => array_unique(explode(',', $row->types)),
                ]
            ]);
        return response()->json($entries);
    });

});
