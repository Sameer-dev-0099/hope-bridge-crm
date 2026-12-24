<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\PipelineStage;
use Illuminate\Support\Facades\Auth;

class ContactObserver
{
    public function updated(Contact $contact): void
    {
        if (! $contact->wasChanged('pipeline_stage_id')) {
            return;
        }

        $oldStageId = $contact->getOriginal('pipeline_stage_id');
        $newStageId = $contact->pipeline_stage_id;

        $stages = PipelineStage::whereIn('id', array_filter([$oldStageId, $newStageId]))
            ->pluck('name', 'id');

        ActivityLog::create([
            'user_id' => Auth::id() ?? $contact->user_id,
            'event' => 'stage_changed',
            'meta' => [
                'contact_id' => $contact->id,
                'contact_name' => $contact->full_name,
                'old_stage_id' => $oldStageId,
                'old_stage_name' => $stages[$oldStageId] ?? null,
                'new_stage_id' => $newStageId,
                'new_stage_name' => $stages[$newStageId] ?? null,
                'changed_at' => now()->toIso8601String(),
            ],
        ]);
    }
}