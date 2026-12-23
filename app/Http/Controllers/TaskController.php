<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Contact $contact): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $contact->tasks()->create([
            'pipeline_stage_id' => $contact->pipeline_stage_id,
            'user_id' => $validated['user_id'],
            'title' => $validated['title'],
            'due_date' => $validated['due_date'],
            'status' => 'pending',
        ]);

        return back()->with('status', 'Task added.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['sometimes', 'required', 'exists:users,id'],
            'due_date' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'in:pending,done'],
        ]);

        if (array_key_exists('status', $validated)) {
            $validated['completed_at'] = $validated['status'] === 'done' ? now() : null;
        }

        $task->update($validated);

        return back()->with('status', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return back()->with('status', 'Task deleted.');
    }
}