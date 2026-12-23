<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Models\PipelineStage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $query = Contact::with(['pipelineStage', 'user'])->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('organization_name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('contact_type')) {
            $query->where('contact_type', $type);
        }

        if ($stageId = $request->input('pipeline_stage_id')) {
            $query->where('pipeline_stage_id', $stageId);
        }

        $contacts = $query->paginate(15)->withQueryString();
        $stages = PipelineStage::orderBy('sort_order')->get();

        return view('contacts.index', compact('contacts', 'stages'));
    }

    public function create(): View
    {
        $stages = PipelineStage::orderBy('sort_order')->get();

        return view('contacts.create', compact('stages'));
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $contact = Contact::create($data);

        return redirect()
            ->route('contacts.show', $contact)
            ->with('status', 'Contact created successfully.');
    }

    public function show(Contact $contact): View
    {
        $contact->load([
            'pipelineStage',
            'user',
            'notes' => fn ($query) => $query->latest(),
            'tasks' => fn ($query) => $query->with('owner')->orderByRaw("status = 'done'")->orderBy('due_date'),
        ]);

        $users = User::orderBy('name')->get();

        return view('contacts.show', compact('contact', 'users'));
    }

    public function edit(Contact $contact): View
    {
        Gate::authorize('update', $contact);

        $stages = PipelineStage::orderBy('sort_order')->get();

        return view('contacts.edit', compact('contact', 'stages'));
    }

    public function update(UpdateContactRequest $request, Contact $contact): RedirectResponse
    {
        Gate::authorize('update', $contact);

        $contact->update($request->validated());

        return redirect()
            ->route('contacts.show', $contact)
            ->with('status', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        Gate::authorize('delete', $contact);

        $contact->delete();

        return redirect()
            ->route('contacts.index')
            ->with('status', 'Contact deleted successfully.');
    }
}