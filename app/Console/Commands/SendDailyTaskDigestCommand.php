<?php

namespace App\Console\Commands;

use App\Jobs\SendDailyTaskDigestJob;
use App\Models\Task;
use Illuminate\Console\Command;

class SendDailyTaskDigestCommand extends Command
{
    protected $signature = 'tasks:send-daily-digest';

    protected $description = 'Queue daily follow-up digest emails per task owner for due and overdue tasks';

    public function handle(): int
    {
        $tasksByOwner = Task::query()
            ->with(['contact', 'owner'])
            ->where('status', '!=', 'done')
            ->whereDate('due_date', '<=', today())
            ->whereNotNull('user_id')
            ->orderBy('due_date')
            ->get()
            ->groupBy('user_id');

        if ($tasksByOwner->isEmpty()) {
            $this->info('No due or overdue tasks found.');

            return self::SUCCESS;
        }

        $queuedOwners = 0;

        foreach ($tasksByOwner as $ownerId => $tasks) {
            $owner = $tasks->first()?->owner;

            if (! $owner || empty($owner->email)) {
                continue;
            }

            SendDailyTaskDigestJob::dispatch($owner, $tasks->values());
            $queuedOwners++;
        }

        $this->info("Queued daily digest jobs for {$queuedOwners} owner(s).");

        return self::SUCCESS;
    }
}