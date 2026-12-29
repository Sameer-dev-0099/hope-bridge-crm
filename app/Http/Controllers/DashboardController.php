<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\PipelineStage;
use App\Models\Task;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $driver = DB::connection()->getDriverName();

        $metrics = Cache::remember('dashboard.conversion.metrics.v1', now()->addMinutes(5), function () use ($driver) {
            $totalContacts = Contact::count();

            // Stage counts from pipeline_stages (zero Schema calls)
            $stages = PipelineStage::query()
                ->orderBy('sort_order')
                ->withCount('contacts')
                ->get();

            $stageCounts = $stages->pluck('contacts_count', 'name')->toArray();

            // Conversion rate: first contact (total) -> committed/converted stage
            $convertedContacts = Contact::query()
                ->whereHas('pipelineStage', function ($query) {
                    $query->where('is_converted', true);
                })
                ->count();

            $conversionRate = $totalContacts > 0
                ? round(($convertedContacts / $totalContacts) * 100, 1)
                : 0.0;

            // Open & overdue tasks (zero Schema calls)
            $openTasksCount = Task::query()
                ->whereNull('completed_at')
                ->count();

            $overdueTasksCount = Task::query()
                ->whereNull('completed_at')
                ->whereNotNull('due_date')
                ->where('due_date', '<', now())
                ->count();

            // Monthly trend from sample data
            $monthExpr = $driver === 'sqlite'
                ? "strftime('%Y-%m', created_at)"
                : "DATE_FORMAT(created_at, '%Y-%m')";

            $monthlyTrend = Contact::query()
                ->selectRaw("{$monthExpr} as month, COUNT(*) as total")
                ->whereNotNull('created_at')
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->map(fn ($row) => [
                    'month' => $row->month,
                    'total' => (int) $row->total,
                ])
                ->toArray();

            return [
                'totalContacts'     => $totalContacts,
                'convertedContacts' => $convertedContacts,
                'conversionRate'    => $conversionRate,
                'stageCounts'       => $stageCounts,
                'openTasksCount'    => $openTasksCount,
                'overdueTasksCount' => $overdueTasksCount,
                'monthlyTrend'      => $monthlyTrend,
            ];
        });

        // Recent contacts eager-loaded (kept outside aggregate cache so owner/stage stays fresh)
        $recentContacts = Contact::query()
            ->with(['pipelineStage', 'user'])
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', array_merge($metrics, [
            'recentContacts' => $recentContacts,
        ]));
    }
}