<x-app-layout>
    <div class="min-h-screen bg-[#0c0d10] text-zinc-100 flex">
        <aside class="w-60 shrink-0 border-r border-zinc-800/80 bg-[#111216] p-4 hidden lg:flex flex-col justify-between">
            <div class="space-y-6">
                <div class="flex items-center gap-2.5 px-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-indigo-400"></span>
                    <span class="font-semibold tracking-tight text-white">Hope Bridge CRM</span>
                </div>

                <nav class="space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-zinc-400 hover:bg-zinc-800/60 hover:text-white">Dashboard</a>
                    <a href="{{ route('contacts.index') }}" class="block rounded-lg px-3 py-2 text-zinc-400 hover:bg-zinc-800/60 hover:text-white">Contacts</a>
                    <a href="{{ route('board.index') }}" class="block rounded-lg bg-zinc-800 px-3 py-2 font-medium text-white">Kanban Board</a>
                </nav>
            </div>

            <div class="rounded-xl border border-zinc-800 bg-zinc-900/80 p-3 text-xs text-zinc-400">
                Drag cards across stages. Changes save automatically & log to history.
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="border-b border-zinc-800/80 bg-[#111216]/90 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] uppercase tracking-widest text-zinc-500">Pipeline Board</p>
                    <h1 class="text-xl font-semibold text-white">Enquiry Stages</h1>
                </div>

                <div class="flex items-center gap-3">
                    <input
                        id="board-search"
                        type="search"
                        placeholder="Search contacts..."
                        class="w-60 rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-indigo-500 focus:outline-none"
                    >
                    <a href="{{ route('contacts.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                        + Create
                    </a>
                </div>
            </header>

            <div id="board-toast" class="hidden mx-6 mt-4 rounded-lg border border-emerald-500/40 bg-emerald-950/60 px-4 py-2.5 text-sm text-emerald-200"></div>

            <main class="flex-1 overflow-x-auto p-6">
                <div class="flex gap-5 min-w-max items-start">
                    @foreach ($stages as $stage)
                        <section class="w-80 shrink-0 rounded-2xl border border-zinc-800/90 bg-[#14161c] p-3.5">
                            <div class="mb-3 flex items-center justify-between px-1">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
                                    <h2 class="text-sm font-semibold text-zinc-100">{{ $stage->name }}</h2>
                                </div>
                                <span class="rounded-full bg-zinc-800 px-2 py-0.5 text-xs text-zinc-400" data-stage-count="{{ $stage->id }}">
                                    {{ $stage->contacts->count() }}
                                </span>
                            </div>

                            <div
                                class="kanban-column space-y-3 min-h-[420px] rounded-xl p-1 transition"
                                data-stage-id="{{ $stage->id }}"
                            >
                                @foreach ($stage->contacts as $contact)
                                    <article
                                        class="kanban-card cursor-grab active:cursor-grabbing rounded-xl border border-zinc-800 bg-[#1b1e26] p-3.5 hover:border-zinc-700 transition"
                                        data-contact-id="{{ $contact->id }}"
                                        data-search="{{ strtolower($contact->full_name . ' ' . ($contact->organization_name ?? '') . ' ' . ($contact->city ?? '')) }}"
                                    >
                                        <div class="flex items-center justify-between text-[11px] text-zinc-500 mb-1.5">
                                            <span>{{ $contact->updated_at?->format('M d') }}</span>
                                            <span>{{ str_replace('_', ' ', $contact->contact_type) }}</span>
                                        </div>

                                        <a href="{{ route('contacts.show', $contact) }}" class="block text-sm font-semibold text-white hover:text-indigo-300">
                                            {{ $contact->full_name }}
                                        </a>

                                        <p class="mt-1 text-xs text-zinc-400 line-clamp-2">
                                            {{ $contact->organization_name ?: ($contact->city ?: 'Follow-up enquiry') }}
                                        </p>

                                        <div class="mt-3 flex items-center justify-between pt-2.5 border-t border-zinc-800/80 text-xs">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-zinc-800 text-[11px] font-medium text-zinc-200">
                                                    {{ strtoupper(substr($contact->user?->name ?? 'U', 0, 1)) }}
                                                </span>
                                                <span class="truncate text-zinc-300">{{ $contact->user?->name ?? 'Unassigned' }}</span>
                                            </div>

                                            <span class="rounded px-2 py-0.5 text-[11px] bg-zinc-800 text-indigo-300">
                                                {{ $stage->name }}
                                            </span>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const toast = document.getElementById('board-toast');

        function showToast(message, isError = false) {
            toast.textContent = message;
            toast.className = `mx-6 mt-4 rounded-lg border px-4 py-2.5 text-sm ${
                isError
                    ? 'border-rose-500/40 bg-rose-950/70 text-rose-200'
                    : 'border-emerald-500/40 bg-emerald-950/60 text-emerald-200'
            }`;
        }

        function refreshCounts() {
            document.querySelectorAll('.kanban-column').forEach((col) => {
                const id = col.dataset.stageId;
                const badge = document.querySelector(`[data-stage-count="${id}"]`);
                if (badge) badge.textContent = col.querySelectorAll('.kanban-card:not(.hidden)').length;
            });
        }

        document.querySelectorAll('.kanban-column').forEach((column) => {
            new Sortable(column, {
                group: 'pipeline',
                animation: 150,
                ghostClass: 'opacity-40',
                async onEnd(evt) {
                    const card = evt.item;
                    const contactId = card.dataset.contactId;
                    const fromColumn = evt.from;
                    const toColumn = evt.to;
                    const newStageId = Number(toColumn.dataset.stageId);
                    const oldStageId = Number(fromColumn.dataset.stageId);

                    if (newStageId === oldStageId) return;

                    try {
                        const res = await fetch(`/contacts/${contactId}/move`, {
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

                        refreshCounts();
                        showToast(`Moved to ${data.stage_name} and logged activity.`);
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
    </script>
</x-app-layout>