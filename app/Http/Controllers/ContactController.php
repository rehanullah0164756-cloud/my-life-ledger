<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Entry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $contacts = Contact::where('user_id', Auth::id())
            ->orderBy('name')
            ->paginate(20);

        return view('contacts.index', compact('contacts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'relationship' => 'nullable|string|max:100',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:255',
            'notes'        => 'nullable|string|max:1000',
        ]);

        Contact::create(array_merge($validated, ['user_id' => Auth::id()]));

        return back()->with('success', 'Contact added!');
    }

    public function show(Contact $contact): View
    {
        abort_unless($contact->user_id === Auth::id(), 403);

        $entries = Entry::forUser(Auth::id())
            ->whereJsonContains('contact_ids', $contact->id)
            ->with('financialRecord')
            ->orderByDesc('entry_date')
            ->paginate(15);

        $financialSummary = [
            'loans_given' => $contact->user->financialRecords()
                ->where('contact_id', $contact->id)
                ->loansGiven()
                ->sum('amount'),
            'loans_taken' => $contact->user->financialRecords()
                ->where('contact_id', $contact->id)
                ->loansTaken()
                ->sum('amount'),
            'sadaqah'     => $contact->user->financialRecords()
                ->where('contact_id', $contact->id)
                ->sadaqah()
                ->sum('amount'),
        ];

        return view('contacts.show', compact('contact', 'entries', 'financialSummary'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        abort_unless($contact->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'relationship' => 'nullable|string|max:100',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:255',
            'notes'        => 'nullable|string|max:1000',
        ]);

        $contact->update($validated);
        return back()->with('success', 'Contact updated!');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        abort_unless($contact->user_id === Auth::id(), 403);
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }
}
