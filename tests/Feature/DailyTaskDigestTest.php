<?php

namespace Tests\Feature;

use App\Jobs\SendDailyTaskDigestJob;
use App\Mail\DailyTaskDigestMail;
use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\PipelineStage;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DailyTaskDigestTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_queues_digest_job_only_for_owners_with_due_or_overdue_tasks(): void
    {
        Queue::fake();

        $stage = PipelineStage::create([
            'name' => 'Follow Up',
            'slug' => 'follow-up',
            'sort_order' => 1,
        ]);

        $ownerA = User::factory()->create(['email' => 'owner-a@example.test']);
        $ownerB = User::factory()->create(['email' => 'owner-b@example.test']);
        $ownerC = User::factory()->create(['email' => 'owner-c@example.test']);

        $contact = Contact::create([
            'full_name' => 'Sample Donor Family',
            'contact_type' => 'donor_family',
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerA->id,
        ]);

        $overdueTaskA = Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerA->id,
            'title' => 'Overdue call for Owner A',
            'due_date' => today()->subDays(2),
            'status' => 'pending',
        ]);

        $dueTodayTaskB = Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerB->id,
            'title' => 'Due today call for Owner B',
            'due_date' => today(),
            'status' => 'pending',
        ]);

        // Should be excluded: completed task
        Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerA->id,
            'title' => 'Completed task',
            'due_date' => today()->subDay(),
            'status' => 'done',
            'completed_at' => now(),
        ]);

        // Should be excluded: future task
        Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerA->id,
            'title' => 'Future task',
            'due_date' => today()->addDays(5),
            'status' => 'pending',
        ]);

        // Owner C has no due/overdue tasks
        Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerC->id,
            'title' => 'Owner C future task',
            'due_date' => today()->addDays(3),
            'status' => 'pending',
        ]);

        $this->artisan('tasks:send-daily-digest')
            ->assertExitCode(0);

        Queue::assertPushed(SendDailyTaskDigestJob::class, 2);

        Queue::assertPushed(SendDailyTaskDigestJob::class, function (SendDailyTaskDigestJob $job) use ($ownerA, $overdueTaskA) {
            return $job->owner->is($ownerA)
                && $job->tasks->count() === 1
                && $job->tasks->first()->is($overdueTaskA);
        });

        Queue::assertPushed(SendDailyTaskDigestJob::class, function (SendDailyTaskDigestJob $job) use ($ownerB, $dueTodayTaskB) {
            return $job->owner->is($ownerB)
                && $job->tasks->count() === 1
                && $job->tasks->first()->is($dueTodayTaskB);
        });
    }

    public function test_job_queues_mailable_with_only_that_owners_tasks_and_logs_activity(): void
    {
        Mail::fake();

        $stage = PipelineStage::create([
            'name' => 'Follow Up',
            'slug' => 'follow-up',
            'sort_order' => 1,
        ]);

        $ownerA = User::factory()->create(['email' => 'owner-a@example.test']);
        $ownerB = User::factory()->create(['email' => 'owner-b@example.test']);

        $contact = Contact::create([
            'full_name' => 'Sample Donor Family',
            'contact_type' => 'donor_family',
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerA->id,
        ]);

        $taskA = Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerA->id,
            'title' => 'Owner A task',
            'due_date' => today(),
            'status' => 'pending',
        ]);

        $taskB = Task::create([
            'contact_id' => $contact->id,
            'pipeline_stage_id' => $stage->id,
            'user_id' => $ownerB->id,
            'title' => 'Owner B task',
            'due_date' => today(),
            'status' => 'pending',
        ]);

        $job = new SendDailyTaskDigestJob($ownerA, collect([$taskA]));
        $job->handle();

        Mail::assertQueued(DailyTaskDigestMail::class, function (DailyTaskDigestMail $mail) use ($ownerA, $taskA, $taskB) {
            return $mail->hasTo($ownerA->email)
                && $mail->tasks->count() === 1
                && $mail->tasks->contains('id', $taskA->id)
                && ! $mail->tasks->contains('id', $taskB->id);
        });

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $ownerA->id,
            'event' => 'daily_digest_queued',
        ]);

        $log = ActivityLog::where('user_id', $ownerA->id)->first();
        $this->assertSame([$taskA->id], $log->meta['task_ids']);
    }
}