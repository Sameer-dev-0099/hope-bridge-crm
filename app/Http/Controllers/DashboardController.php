<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalContacts = Contact::count();

        $stageCounts = Schema::hasColumn('contacts', 'stage')
            ? Contact::selectRaw('stage, COUNT(*) as total')
                ->groupBy('stage')
                ->pluck('total', 'stage')
                ->toArray()
            : [];

        $recentContacts = Contact::latest()->take(6)->get();

        $openTasksCount = 0;
        $overdueTasksCount = 0;

        if (class_exists(\App\Models\Task::class)) {
            $taskQuery = \App\Models\Task::query();
            if (Schema::hasColumn('tasks', 'completed_at')) {
                $openTasksCount = (clone $taskQuery)->whereNull('completed_at')->count();
                if (Schema::hasColumn('tasks', 'due_date')) {
                    $overdueTasksCount = (clone $taskQuery)
                        ->whereNull('completed_at')
                        ->whereNotNull('due_date')
                        ->where('due_date', '<', now())
                        ->count();
                }
            }
        }

        return view('dashboard', [
            'totalContacts'     => $totalContacts,
            'stageCounts'       => $stageCounts,
            'recentContacts'    => $recentContacts,
            'openTasksCount'    => $openTasksCount,
            'overdueTasksCount' => $overdueTasksCount,
        ]);
    }
}