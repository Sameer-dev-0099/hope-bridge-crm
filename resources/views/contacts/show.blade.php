@extends('layouts.app')

@section('title', $contact->full_name)

@section('content')
<style>
    .hb-show-wrap {
        max-width: 1020px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .hb-show-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .hb-head-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .hb-alert-success {
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid rgba(16, 185, 129, 0.4);
        background-color: var(--bg-subtle);
        color: var(--text-main);
        font-size: 14px;
    }

    .hb-dl-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin: 0;
    }

    .hb-dt {
        font-size: 12px;
        color: var(--text-muted);
    }

    .hb-dd {
        margin: 4px 0 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
    }

    .hb-task-form {
        display: grid;
        grid-template-columns: 2.2fr 1.2fr 1fr 0.9fr;
        gap: 12px;
        align-items: end;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 16px;
    }

    .hb-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .hb-error {
        margin-top: 4px;
        font-size: 12px;
        color: #ef4444;
    }

    .hb-task-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .hb-task-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px;
        border-radius: 14px;
        border: 1px solid var(--border-color);
        background-color: var(--bg-card);
    }

    .hb-task-item.overdue {
        border-color: #ef4444;
        background-color: rgba(239, 68, 68, 0.08);
    }

    .hb-task-item.done {
        background-color: var(--bg-subtle);
    }

    .hb-task-title {
        font-size: 14px;
        font-weight: 700;
    }

    .hb-task-title.done {
        text-decoration: line-through;
        color: var(--text-muted);
    }

    .hb-pill {
        display: inline-flex;
        align-items: center;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid var(--border-color);
        background-color: var(--bg-subtle);
    }

    .hb-pill.overdue {
        border-color: #ef4444;
        color: #ef4444;
    }

    .hb-btn-primary {
        background-color: var(--accent-mint);
        color: var(--accent-text-on-mint);
        border: none;
        font-weight: 700;
    }

    @media (max-width: 820px) {
        .hb-dl-grid,
        .hb-task-form {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hb-show-wrap">
    <div class="hb-show-head">
        <div>
            <h2 style="margin:0;font-size:20px;">{{ $contact->full_name }}</h2>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">
                {{ str_replace('_', ' ', ucfirst($contact->contact_type)) }}
                · Stage: {{ $contact->pipelineStage?->name ?? 'Unassigned' }}
            </div>
        </div>

        <div class="hb-head-actions">
            @can('update', $contact)
                <a href="{{ route('contacts.edit', $contact) }}" class="hb-btn hb-btn-primary">Edit Contact</a>
            @endcan
            <a href="{{ route('contacts.index') }}" class="hb-btn">← Back to Contacts</a>
        </div>
    </div>

    @if (session('status'))
        <div class="hb-alert-success">{{ session('status') }}</div>
    @endif

    <div class="hb-card">
        <h3 style="margin:0 0 14px;font-size:16px;">Contact Details</h3>
        <dl class="hb-dl-grid">
            <div>
                <dt class="hb-dt">Organization</dt>
                <dd class="hb-dd">{{ $contact->organization_name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="hb-dt">Assigned Owner</dt>
                <dd class="hb-dd">{{ $contact->user?->name ?? 'Unassigned' }}</dd>
            </div>
            <div>
                <dt class="hb-dt">Email</dt>
                <dd class="hb-dd">{{ $contact->email ?: '—' }}</dd>
            </div>
            <div>
                <dt class="hb-dt">Phone</dt>
                <dd class="hb-dd">{{ $contact->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="hb-dt">City</dt>
                <dd class="hb-dd">{{ $contact->city ?: '—' }}</dd>
            </div>
            <div>
                <dt class="hb-dt">Created At</dt>
                <dd class="hb-dd">{{ $contact->created_at?->format('M d, Y h:i A') }}</dd>
            </div>
        </dl>
    </div>

    <div class="hb-card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
            <h3 style="margin:0;font-size:16px;">Follow-Up Tasks ({{ $contact->tasks->count() }})</h3>
            <span style="font-size:12px;font-weight:700;color:#ef4444;">
                Overdue: {{ $contact->tasks->where('is_overdue', true)->count() }}
            </span>
        </div>

        <form method="POST" action="{{ route('contacts.tasks.store', $contact) }}" class="hb-task-form">
            @csrf

            <div>
                <label for="task_title" class="hb-label">Task Title</label>
                <input
                    id="task_title"
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    placeholder="e.g. Call donor family for pledge confirmation"
                    class="hb-input"
                >
                @error('title')
                    <p class="hb-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="due_date" class="hb-label">Due Date</label>
                <input
                    id="due_date"
                    type="date"
                    name="due_date"
                    value="{{ old('due_date', now()->toDateString()) }}"
                    required
                    class="hb-input"
                >
                @error('due_date')
                    <p class="hb-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="task_user_id" class="hb-label">Owner</label>
                <select id="task_user_id" name="user_id" required class="hb-select">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', auth()->id()) == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="hb-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit" class="hb-btn hb-btn-primary" style="width:100%;">Add Task</button>
            </div>
        </form>

        <div class="hb-task-list">
            @forelse ($contact->tasks as $task)
                @php
                    $isDone = $task->status === 'done';
                    $isOverdue = $task->is_overdue;
                @endphp
                <div class="hb-task-item {{ $isOverdue ? 'overdue' : ($isDone ? 'done' : '') }}">
                    <div>
                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                            <span class="hb-task-title {{ $isDone ? 'done' : '' }}">{{ $task->title }}</span>
                            @if ($isOverdue)
                                <span class="hb-pill overdue">Overdue</span>
                            @elseif ($isDone)
                                <span class="hb-pill">Done</span>
                            @else
                                <span class="hb-pill">Pending</span>
                            @endif
                        </div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                            Due: {{ $task->due_date?->format('M d, Y') ?? 'No due date' }}
                            · Owner: {{ $task->owner?->name ?? 'Unassigned' }}
                            @if ($isDone && $task->completed_at)
                                · Completed {{ $task->completed_at->diffForHumans() }}
                            @endif
                        </div>
                    </div>

                    <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                        <form method="POST" action="{{ route('tasks.update', $task) }}" style="display:flex;gap:6px;align-items:center;">
                            @csrf
                            @method('PATCH')
                            <select name="user_id" class="hb-select" style="width:auto;padding:6px 10px;font-size:12px;">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected($task->user_id == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="hb-btn" style="padding:6px 10px;font-size:12px;">Reassign</button>
                        </form>

                        <form method="POST" action="{{ route('tasks.update', $task) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $isDone ? 'pending' : 'done' }}">
                            <button type="submit" class="hb-btn" style="padding:6px 10px;font-size:12px;">
                                {{ $isDone ? 'Reopen' : 'Mark Done' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="hb-btn" style="padding:6px 10px;font-size:12px;color:#ef4444;">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="color:var(--text-muted);font-size:14px;">Abhi koi follow-up task nahi hai.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection