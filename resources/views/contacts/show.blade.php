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
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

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

            <!-- Follow-Up Tasks Section -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900">
                        Follow-Up Tasks ({{ $contact->tasks->count() }})
                    </h3>
                    <span class="text-xs font-medium text-red-600">
                        Overdue: {{ $contact->tasks->where('is_overdue', true)->count() }}
                    </span>
                </div>

                <!-- Create Task Form -->
                <form method="POST" action="{{ route('contacts.tasks.store', $contact) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 border-b pb-5">
                    @csrf
                    <div class="sm:col-span-5">
                        <label for="task_title" class="block text-xs font-medium text-gray-700 mb-1">Task Title</label>
                        <input id="task_title"
                               type="text"
                               name="title"
                               value="{{ old('title') }}"
                               required
                               placeholder="e.g. Call donor family for pledge confirmation"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="due_date" class="block text-xs font-medium text-gray-700 mb-1">Due Date</label>
                        <input id="due_date"
                               type="date"
                               name="due_date"
                               value="{{ old('due_date', now()->toDateString()) }}"
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @error('due_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="task_user_id" class="block text-xs font-medium text-gray-700 mb-1">Owner</label>
                        <select id="task_user_id"
                                name="user_id"
                                required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach ($users as$user)
                                <option value="{{ $user->id }}" @selected(old('user_id', auth()->id()) == $user->id)>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2 flex items-end">
                        <button type="submit"
                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Add Task
                        </button>
                    </div>
                </form>

                <!-- Tasks List -->
                <div class="space-y-3">
                    @forelse ($contact->tasks as$task)
                        @php
                            $isDone =$task->status === 'done';
                            $isOverdue =$task->is_overdue;
                        @endphp
                        <div class="rounded-lg border p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 {{ $isOverdue ? 'border-red-400 bg-red-50' : ($isDone ? 'border-gray-200 bg-gray-50' : 'border-gray-200 bg-white') }}">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold {{ $isDone ? 'line-through text-gray-400' : 'text-gray-900' }}">
                                        {{ $task->title }}
                                    </span>

                                    @if ($isOverdue)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-800 border border-red-300">
                                            Overdue
                                        </span>
                                    @elseif ($isDone)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Done
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">
                                            Pending
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs {{ $isOverdue ? 'text-red-700 font-medium' : 'text-gray-500' }}">
                                    Due: {{ $task->due_date?->format('M d, Y') ?? 'No due date' }}
                                    · Owner: {{ $task->owner?->name ?? 'Unassigned' }}
                                    @if ($isDone &&$task->completed_at)
                                        · Completed {{ $task->completed_at->diffForHumans() }}
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <!-- Reassign Owner -->
                                <form