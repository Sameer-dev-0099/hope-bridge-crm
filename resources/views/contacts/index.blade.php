@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
<style>
    .hb-contacts-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .hb-filter-form {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        align-items: end;
    }

    .hb-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .hb-filter-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .hb-btn-primary {
        background-color: var(--accent-mint);
        color: var(--accent-text-on-mint);
        border: none;
        font-weight: 700;
    }

    .hb-btn-dark {
        background-color: var(--accent-forest);
        color: #ffffff;
        border: none;
    }

    .hb-badge-stage {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background-color: var(--bg-subtle);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        white-space: nowrap;
    }

    .hb-link {
        color: var(--text-main);
        font-weight: 700;
        text-decoration: none;
    }

    .hb-link:hover {
        text-decoration: underline;
    }

    .hb-subtext {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .hb-row-actions {
        display: inline-flex;
        gap: 8px;
        align-items: center;
    }

    .hb-pagination {
        padding: 14px 20px;
        border-top: 1px solid var(--border-color);
    }

    .hb-table-card {
        padding: 0;
        overflow: hidden;
    }

    @media (max-width: 900px) {
        .hb-filter-form {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hb-contacts-head">
    <div>
        <h2 style="margin:0;font-size:18px;">Contacts</h2>
        <div class="hb-subtext">Donors, volunteers, aur school partners ki directory.</div>
    </div>
    <a href="{{ route('contacts.create') }}" class="hb-btn hb-btn-primary">
        + Add Contact
    </a>
</div>

<div class="hb-card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('contacts.index') }}" class="hb-filter-form">
        <div>
            <label for="search" class="hb-label">Search</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Name, email, org, city..."
                class="hb-input"
            >
        </div>

        <div>
            <label for="contact_type" class="hb-label">Contact Type</label>
            <select id="contact_type" name="contact_type" class="hb-select">
                <option value="">All Types</option>
                <option value="donor_family" @selected(request('contact_type') === 'donor_family')>Donor Family</option>
                <option value="volunteer" @selected(request('contact_type') === 'volunteer')>Volunteer</option>
                <option value="school_partner" @selected(request('contact_type') === 'school_partner')>School Partner</option>
            </select>
        </div>

        <div>
            <label for="pipeline_stage_id" class="hb-label">Pipeline Stage</label>
            <select id="pipeline_stage_id" name="pipeline_stage_id" class="hb-select">
                <option value="">All Stages</option>
                @foreach ($stages as $stage)
                    <option value="{{ $stage->id }}" @selected((string) request('pipeline_stage_id') === (string) $stage->id)>
                        {{ $stage->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="hb-filter-actions">
            <button type="submit" class="hb-btn hb-btn-dark">Filter</button>
            <a href="{{ route('contacts.index') }}" class="hb-btn">Reset</a>
        </div>
    </form>
</div>

<div class="hb-card hb-table-card">
    <div class="hb-table-wrap">
        <table class="hb-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Stage</th>
                    <th>Owner</th>
                    <th>Organization / City</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td>
                            <a href="{{ route('contacts.show', $contact) }}" class="hb-link">
                                {{ $contact->full_name }}
                            </a>
                            @if ($contact->email)
                                <div class="hb-subtext">{{ $contact->email }}</div>
                            @endif
                        </td>
                        <td>{{ str_replace('_', ' ', ucfirst($contact->contact_type)) }}</td>
                        <td>
                            <span class="hb-badge-stage">
                                {{ $contact->pipelineStage?->name ?? 'Unassigned' }}
                            </span>
                        </td>
                        <td>{{ $contact->user?->name ?? 'Unassigned' }}</td>
                        <td>
                            <div>{{ $contact->organization_name ?: '—' }}</div>
                            <div class="hb-subtext">{{ $contact->city ?: '—' }}</div>
                        </td>
                        <td style="text-align:right;">
                            <div class="hb-row-actions">
                                <a href="{{ route('contacts.show', $contact) }}" class="hb-btn">View</a>
                                @can('update', $contact)
                                    <a href="{{ route('contacts.edit', $contact) }}" class="hb-btn">Edit</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--text-muted);padding:28px;">
                            No contacts found matching your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($contacts->hasPages())
        <div class="hb-pagination">
            {{ $contacts->links() }}
        </div>
    @endif
</div>
@endsection