<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;

class NoteController extends Controller
{
    public function store(StoreNoteRequest $request, Contact $contact): RedirectResponse
    {
        $contact->notes()->create($request->validated());

        return redirect()
            ->route('contacts.show', $contact)
            ->with('status', 'Note added successfully.');
    }
}