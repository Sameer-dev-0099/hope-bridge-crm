@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .hb-grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 16px; }
    .hb-grid-2 { display: grid; grid-template-columns: 1.4fr 1fr; gap: 16px; margin-bottom: 16px; }
    .hb-hero { background: var(--accent-forest); color: #fff; border-radius: 18px; padding: 22px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 16px; }
    .hb-kpi-label { font-size: 13px; color: var(--text-muted); }
    .hb-kpi-val { font-size: 28px; font-weight: 800; margin-top: 6px; }
    .hb-kpi-sub { font-size: 12px; color: var(--text-muted); margin-top: 4px; }
    .hb-stage-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border-color); font-size: 14px; }
    .hb-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    @media (max-width: 1100px) { .hb-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 900px) { .hb-grid-4, .hb-grid-2 { grid-template-columns: 1fr; } }
</style>

<div class="hb-hero">
    <div>
        <div style="font-size:12px;opacity:.8;">Hope Bridge Foundation CRM</div>
        <h2 style="margin:4px 0 6px;font-size:22px;">Assalam-o-Alaikum, {{ auth()->user()->name }}</h2>
        <div style="font-size:14px;opacity:.9;">Central Overview of Donors, Families, and Follow-Up Pipeline.</div>
    </div>
    <div class="hb-actions">
        <a href="{{ route('contacts.create') }}" class="hb-btn-mint" style="width:auto;margin:0;text-decoration:none;">+ New Contact</a>
        <a href="{{ route('board.index') }}" class="hb-btn">Open Board</a>
    </div>
</div>

<div class="hb-grid-4">
    <div class="hb-card">
        <div class="hb-kpi-label">Total Contacts</div>
        <div class="hb-kpi-val">{{ $totalContacts }}</div>
    </div>
    <div class="hb-card">
        <div class="hb-kpi-label">Conversion Rate</div>
        <div class="hb-kpi-val">{{ $conversionRate }}%</div>
        <div class="hb-kpi-sub">{{ $convertedContacts }} converted sponsors</div>
    </div>
    <div class="hb-card">
        <div class="hb-kpi-label">Open Follow-Up Tasks</div>
        <div class="hb-kpi-val">{{ $openTasksCount }}</div>
    </div>
    <div class="hb-card">
        <div class="hb-kpi-label">Overdue Tasks</div>
        <div class="hb-kpi-val">{{ $overdueTasksCount }}</div>
    </div>
</div>

<div class="hb-grid-2">
    <div class="hb-card">
        <h3 style="margin:0 0 12px;font-size:16px;">Recent Contacts</h3>
        <div class="hb-table-wrap">
            <table class="hb-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Stage</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentContacts as $contact)
                        <tr>
                            <td>{{ $contact->full_name ?? $contact->name ?? ('Contact #' . $contact->id) }}</td>
                            <td>{{ $contact->pipelineStage->name ?? $contact->stage ?? '—' }}</td>
                            <td><a href="{{ route('contacts.show', $contact) }}" class="hb-btn">View</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="color:var(--text-muted);">No contacts are available at the moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="hb-card">
        <h3 style="margin:0 0 12px;font-size:16px;">Pipeline Stages</h3>
        @forelse($stageCounts as $stage => $count)
            <div class="hb-stage-row">
                <span style="text-transform:capitalize;">{{ str_replace('_', ' ', $stage) }}</span>
                <strong>{{ $count }}</strong>
            </div>
        @empty
            <div style="color:var(--text-muted);font-size:14px;">Stage data is not available yet.</div>
        @endforelse
    </div>
</div>

<div class="hb-card">
    <h3 style="margin:0 0 12px;font-size:16px;">Monthly Contact Trend</h3>
    @forelse($monthlyTrend as $row)
        <div class="hb-stage-row">
            <span>{{ $row['month'] }}</span>
            <strong>{{ $row['total'] }}</strong>
        </div>
    @empty
        <div style="color:var(--text-muted);font-size:14px;">No monthly trend data available yet.</div>
    @endforelse
</div>
@endsection