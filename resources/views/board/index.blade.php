@extends('layouts.app')

@section('title', 'Pipeline Board')

@section('content')
<style>
    .hb-board-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .hb-board-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .hb-board-search {
        width: 240px;
        max-width: 100%;
    }

    .hb-board-hint {
        font-size: 13px;
        color: var(--text-muted);
        margin: 4px 0 0;
    }

    .hb-toast {
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background-color: var(--bg-card);
        color: var(--text-main);
        font-size: 14px;
        margin-bottom: 16px;
    }

    .hb-toast.error {
        border-color: #dc2626;
        color: #ef4444;
    }

    .hb-board-scroll {
        width: 100%;
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .hb-board-columns {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        min-width: max-content;
    }

    .hb-stage-col {
        width: 310px;
        flex-shrink: 0;
        background-color: var(--bg-sidebar);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 14px;
    }

    .hb-stage-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        padding: 0 4px;
    }

    .hb-stage-title-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hb-stage-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background-color: var(--accent-mint);
    }

    .hb-stage-title {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
    }

    .hb-stage-count {
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        border-radius: 999px;
        padding: 2px 9px;
        font-size: 12px;
        font-weight: 600;
    }

    .kanban-column {
        min-height: 400px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-radius: 12px;
        padding: 2px;
    }

    .kanban-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 14px;
        cursor: grab;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }

    .kanban-card:active {
        cursor: grabbing;
    }

    .kanban-card:hover {
        border-color: var(--accent-mint);
    }

    .kanban-card.hidden,
    .hb-hidden {
        display: none !important;
    }

    .hb-card-meta {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .hb-card-title {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        text-decoration: none;
    }

    .hb-card-sub {
        margin: 6px 0 0;
        font-size: 12px;
        color: var(--text-muted);
        line-height: 1.4;
    }

    .hb-card-footer {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 12px;
    }

    .hb-assignee {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .hb-avatar-sm {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background-color: var(--accent-forest);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .hb-stage-pill {
        background-color: var(--bg-subtle);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 3px 8px;
        font-size: 11px;
        color: var(--text-muted);
        white-space: nowrap;
    }

    .hb-btn-primary {
        background-color: var(--accent-mint);
        color: var(--accent-text-on-mint);
        border: none;
        font-weight: 700;
    }
</style>

<div class="hb-board-head">
    <div>
        <h2 style="margin:0;font-size:18px;">Enquiry Stages</h2>
        <p class="hb-board-hint">Drag cards across stages. Changes save automatically & log to history.</p>
    </div>

    <div class="hb-board-controls">
        <input
            id="board-search"
            type="search"
            placeholder="Search contacts..."
            class="hb-input hb-board-search"
        >
        <a href="{{ route('contacts.create') }}" class="hb-btn hb-btn-primary">
            + Create
        </a>
    </div>
</div>

<div id="board-toast" class="hb-toast hb-hidden"></div>

<div class="hb-board-scroll">
    <div class="hb-board-columns">
        @foreach ($stages as $stage)
            <section class="hb-stage-col">
                <div class="hb-stage-header">
                    <div class="hb-stage-title-wrap">
                        <span class="hb-stage-dot"></span>
                        <h3 class="hb-stage-title">{{ $stage->name }}</h3>
                    </div>
                    <span class="hb-stage-count" data-stage-count="{{ $stage->id }}">
                        {{ $stage->contacts->count() }}
                    </span>
                </div>

                <div class="kanban-column" data-stage-id="{{ $stage->id }}">
                    @foreach ($stage->contacts as $contact)
                        <article
                            class="kanban-card"
                            data-contact-id="{{ $contact->id }}"
                            data-search="{{ strtolower($contact->full_name . ' ' . ($contact->organization_name ?? '') . ' ' . ($contact->city ?? '')) }}"
                        >
                            <div class="hb-card-meta">
                                <span>{{ $contact->updated_at?->format('M d') }}</span>
                                <span>{{ str_replace('_', ' ', $contact->contact_type) }}</span>
                            </div>

                            <a href="{{ route('contacts.show', $contact) }}" class="hb-card-title">
                                {{ $contact->full_name }}
                            </a>

                            <p class="hb-card-sub">
                                {{ $contact->organization_name ?: ($contact->city ?: 'Follow-up enquiry') }}
                            </p>

                            <div class="hb-card-footer">
                                <div class="hb-assignee">
                                    <span class="hb-avatar-sm">
                                        {{ strtoupper(substr($contact->user?->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        {{ $contact->user?->name ?? 'Unassigned' }}
                                    </span>
                                </div>

                                <span class="hb-stage-pill">{{ $stage->name }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const toast = document.getElementById('board-toast');

        function showToast(message, isError) {
            toast.textContent = message;
            toast.className = isError ? 'hb-toast error' : 'hb-toast';
        }

        function refreshCounts() {
            document.querySelectorAll('.kanban-column').forEach((col) => {
                const id = col.dataset.stageId;
                const badge = document.querySelector('[data-stage-count="' + id + '"]');
                if (badge) {
                    badge.textContent = col.querySelectorAll('.kanban-card:not(.hidden)').length;
                }
            });
        }

        document.querySelectorAll('.kanban-column').forEach((column) => {
            new Sortable(column, {
                group: 'pipeline',
                animation: 150,
                async onEnd(evt) {
                    const card = evt.item;
                    const contactId = card.dataset.contactId;
                    const fromColumn = evt.from;
                    const toColumn = evt.to;
                    const newStageId = Number(toColumn.dataset.stageId);
                    const oldStageId = Number(fromColumn.dataset.stageId);

                    if (newStageId === oldStageId) return;

                    try {
                        const res = await fetch('/contacts/' + contactId + '/move', {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({ pipeline_stage_id: newStageId }),
                        });

                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Move failed.');

                        const pill = card.querySelector('.hb-stage-pill');
                        if (pill && data.stage_name) pill.textContent = data.stage_name;

                        refreshCounts();
                        showToast('Moved to ' + data.stage_name + ' and logged activity.', false);
                    } catch (err) {
                        fromColumn.insertBefore(card, fromColumn.children[evt.oldIndex] || null);
                        refreshCounts();
                        showToast(err.message, true);
                    }
                },
            });
        });

        document.getElementById('board-search')?.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('.kanban-card').forEach((card) => {
                card.classList.toggle('hidden', q !== '' && !card.dataset.search.includes(q));
            });
            refreshCounts();
        });
    })();
</script>
@endsection