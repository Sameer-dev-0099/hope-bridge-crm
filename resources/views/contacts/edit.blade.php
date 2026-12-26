@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
<style>
    .hb-form-wrap {
        max-width: 780px;
        margin: 0 auto;
    }

    .hb-form-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .hb-form-grid {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .hb-row-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .hb-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .hb-error {
        margin-top: 6px;
        font-size: 13px;
        color: #ef4444;
    }

    .hb-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 8px;
    }

    .hb-btn-primary {
        background-color: var(--accent-mint);
        color: var(--accent-text-on-mint);
        border: none;
        font-weight: 700;
    }

    .hb-danger-card {
        margin-top: 16px;
        border: 1px solid rgba(239, 68, 68, 0.35);
    }

    .hb-danger-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .hb-btn-danger {
        background-color: #dc2626;
        color: #ffffff;
        border: none;
        font-weight: 700;
    }

    .hb-btn-danger:hover {
        background-color: #b91c1c;
    }

    @media (max-width: 700px) {
        .hb-row-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hb-form-wrap">
    <div class="hb-form-head">
        <div>
            <h2 style="margin:0;font-size:18px;">Edit Contact — {{ $contact->full_name }}</h2>
            <div style="font-size:13px;color:var(--text-muted);">Contact details aur pipeline stage update karein.</div>
        </div>
        <a href="{{ route('contacts.show', $contact) }}" class="hb-btn">
            ← Back to Contact
        </a>
    </div>

    <div class="hb-card">
        <form method="POST" action="{{ route('contacts.update', $contact) }}" class="hb-form-grid">
            @csrf
            @method('PUT')

            <div>
                <label for="full_name" class="hb-label">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name', $contact->full_name) }}"
                    required
                    class="hb-input"
                >
                @error('full_name')
                    <p class="hb-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="hb-row-2">
                <div>
                    <label for="contact_type" class="hb-label">Contact Type *</label>
                    <select id="contact_type" name="contact_type" required class="hb-select">
                        <option value="">Select Type</option>
                        <option value="donor_family" @selected(old('contact_type', $contact->contact_type) === 'donor_family')>Donor Family</option>
                        <option value="volunteer" @selected(old('contact_type', $contact->contact_type) === 'volunteer')>Volunteer</option>
                        <option value="school_partner" @selected(old('contact_type', $contact->contact_type) === 'school_partner')>School Partner</option>
                    </select>
                    @error('contact_type')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pipeline_stage_id" class="hb-label">Pipeline Stage *</label>
                    <select id="pipeline_stage_id" name="pipeline_stage_id" required class="hb-select">
                        <option value="">Select Stage</option>
                        @foreach ($stages as $stage)
                            <option value="{{ $stage->id }}" @selected((string) old('pipeline_stage_id', $contact->pipeline_stage_id) === (string) $stage->id)>
                                {{ $stage->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('pipeline_stage_id')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="hb-row-2">
                <div>
                    <label for="organization_name" class="hb-label">Organization Name</label>
                    <input
                        type="text"
                        id="organization_name"
                        name="organization_name"
                        value="{{ old('organization_name', $contact->organization_name) }}"
                        class="hb-input"
                    >
                    @error('organization_name')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city" class="hb-label">City</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city', $contact->city) }}"
                        class="hb-input"
                    >
                    @error('city')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="hb-row-2">
                <div>
                    <label for="email" class="hb-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $contact->email) }}"
                        class="hb-input"
                    >
                    @error('email')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="hb-label">Phone</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $contact->phone) }}"
                        class="hb-input"
                    >
                    @error('phone')
                        <p class="hb-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="hb-form-actions">
                <a href="{{ route('contacts.show', $contact) }}" class="hb-btn">Cancel</a>
                <button type="submit" class="hb-btn hb-btn-primary">Update Contact</button>
            </div>
        </form>
    </div>

    @can('delete', $contact)
        <div class="hb-card hb-danger-card">
            <div class="hb-danger-row">
                <div>
                    <h3 style="margin:0;font-size:15px;color:#ef4444;">Delete Contact</h3>
                    <p style="margin:4px 0 0;font-size:13px;color:var(--text-muted);">
                        This action permanently removes the contact and its notes.
                    </p>
                </div>
                <form method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this contact permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hb-btn hb-btn-danger">Delete</button>
                </form>
            </div>
        </div>
    @endcan
</div>
@endsection