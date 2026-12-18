<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Contact') }} — {{ $contact->full_name }}
            </h2>
            <a href="{{ route('contacts.show', $contact) }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Back to Contact
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('contacts.update', $contact) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                        <input type="text"
                               id="full_name"
                               name="full_name"
                               value="{{ old('full_name', $contact->full_name) }}"
                               required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @error('full_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="contact_type" class="block text-sm font-medium text-gray-700">Contact Type *</label>
                            <select id="contact_type"
                                    name="contact_type"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Select Type</option>
                                <option value="donor_family" @selected(old('contact_type', $contact->contact_type) === 'donor_family')>Donor Family</option>
                                <option value="volunteer" @selected(old('contact_type', $contact->contact_type) === 'volunteer')>Volunteer</option>
                                <option value="school_partner" @selected(old('contact_type', $contact->contact_type) === 'school_partner')>School Partner</option>
                            </select>
                            @error('contact_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pipeline_stage_id" class="block text-sm font-medium text-gray-700">Pipeline Stage *</label>
                            <select id="pipeline_stage_id"
                                    name="pipeline_stage_id"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Select Stage</option>
                                @foreach ($stages as $stage)
                                    <option value="{{ $stage->id }}" @selected((string) old('pipeline_stage_id', $contact->pipeline_stage_id) === (string) $stage->id)>
                                        {{ $stage->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pipeline_stage_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="organization_name" class="block text-sm font-medium text-gray-700">Organization Name</label>
                            <input type="text"
                                   id="organization_name"
                                   name="organization_name"
                                   value="{{ old('organization_name', $contact->organization_name) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('organization_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                            <input type="text"
                                   id="city"
                                   name="city"
                                   value="{{ old('city', $contact->city) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('city')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $contact->email) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $contact->phone) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('contacts.show', $contact) }}"
                           class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Update Contact
                        </button>
                    </div>
                </form>
            </div>

            @can('delete', $contact)
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-red-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-red-700">Delete Contact</h3>
                            <p class="text-xs text-gray-500 mt-1">This action permanently removes the contact and its notes.</p>
                        </div>
                        <form method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this contact permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>