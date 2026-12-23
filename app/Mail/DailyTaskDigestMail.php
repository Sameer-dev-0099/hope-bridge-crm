<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DailyTaskDigestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, \App\Models\Task>  $tasks
     */
    public function __construct(
        public readonly User $owner,
        public readonly Collection $tasks,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Hope Bridge CRM — Daily Follow-Up Digest (' . $this->tasks->count() . ' due)',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.daily-task-digest',
        );
    }
}