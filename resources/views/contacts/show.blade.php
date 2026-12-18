<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $contact->full_name }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ str_replace('_', ' ', ucfirst($contact->contact_type)) }} · Stage: {{ $contact->pipelineStage?->name ?? 'Unassigned' }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                @can('update', $contact)
                    <a href="{{ route('contacts.edit', $contact) }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Edit Contact
                    </a>
                @endcan
                <a href="{{ route('contacts.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    ← Back to Contacts
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Contact Details Card -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Contact Details</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Organization</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $contact->organization_name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Assigned Owner</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $contact->user?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $contact->email ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Phone</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $contact->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">City</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $contact->city ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Created At</dt>
                        <dd class="font-medium text-gray-900 mt-0.5">{{ $contact->created_at?->format('M d, Y h:i A') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Add Note Form -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-3">Add Note</h3>
                <form method="POST" action="{{ route('contacts.notes.store', $contact) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="body" class="sr-only">Note body</label>
                        <textarea id="body"
                                  name="body"
                                  rows="3"
                                  required
                                  placeholder="Write a follow-up note, meeting summary, or pledge detail..."
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Add Note
                        </button>
                    </div>
                </form>
            </div>

            <!-- Notes Timeline -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">
                    Notes Timeline ({{ $contact->notes->count() }})
                </h3>

                @forelse ($contact->notes as $note)
                    <div class="border-l-2 border-indigo-400 pl-4 py-2 mb-4 last:mb-0">
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $note->body }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            {{ $note->created_at?->diffForHumans() }} · {{ $note->created_at?->format('M d, Y h:i A') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No notes added yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>