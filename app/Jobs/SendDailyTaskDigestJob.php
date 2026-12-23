<?php

namespace App\Jobs;

use App\Mail\DailyTaskDigestMail;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class SendDailyTaskDigestJob implements ShouldQueue
{
    use Queueable;

    /**
     * @param  Collection<int, \App\Models\Task>  $tasks
     */
    public function __construct(
        public readonly User $owner,
        public readonly Collection $tasks,
    ) {}

    public function handle(): void
    {
        if ($this->tasks->isEmpty() || empty($this->owner->email)) {
            return;
        }

        Mail::to($this->owner->email)->queue(
            new DailyTaskDigestMail($this->owner, $this->tasks)
        );

        ActivityLog::create([
            'user_id' => $this->owner->id,
            'event' => 'daily_digest_queued',
            'meta' => [
                'task_count' => $this->tasks->count(),
                'task_ids' => $this->tasks->pluck('id')->values()->all(),
                'recipient' => $this->owner->email,
            ],
        ]);
    }
}