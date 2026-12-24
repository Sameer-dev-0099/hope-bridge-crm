<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\PipelineStage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PipelineBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_renders_stages_and_contacts(): void
    {
        $user = User::factory()->create();
        $stage = PipelineStage::create(['name' => 'New Enquiry', 'slug' => 'new-enquiry', 'sort_order' => 1]);
        $contact = Contact::factory()->create([
            'user_id' => $user->id,
            'pipeline_stage_id' => $stage->id,
            'full_name' => 'Amina Tariq',
        ]);

        $response = $this->actingAs($user)->get(route('board.index'));

        $response->assertOk();
        $response->assertSee('New Enquiry');
        $response->assertSee('Amina Tariq');
        $response->assertSee((string) $contact->id);
    }

    public function test_fundraiser_cannot_move_another_fundraisers_contact(): void
    {
        $owner = User::factory()->create(['role' => 'fundraiser']);
        $otherFundraiser = User::factory()->create(['role' => 'fundraiser']);

        $stageA = PipelineStage::create(['name' => 'New', 'slug' => 'new', 'sort_order' => 1]);
        $stageB = PipelineStage::create(['name' => 'Follow Up', 'slug' => 'follow-up', 'sort_order' => 2]);

        $contact = Contact::factory()->create([
            'user_id' => $owner->id,
            'pipeline_stage_id' => $stageA->id,
        ]);

        $response = $this->actingAs($otherFundraiser)
            ->patchJson(route('contacts.move', $contact), [
                'pipeline_stage_id' => $stageB->id,
            ]);

        $response->assertForbidden();
        $this->assertSame($stageA->id, $contact->fresh()->pipeline_stage_id);
        $this->assertSame(0, ActivityLog::count());
    }

    public function test_owner_can_move_contact_and_writes_activity_log(): void
    {
        $owner = User::factory()->create(['role' => 'fundraiser']);

        $stageA = PipelineStage::create(['name' => 'New', 'slug' => 'new', 'sort_order' => 1]);
        $stageB = PipelineStage::create(['name' => 'Committed', 'slug' => 'committed', 'sort_order' => 2]);

        $contact = Contact::factory()->create([
            'user_id' => $owner->id,
            'pipeline_stage_id' => $stageA->id,
        ]);

        $response = $this->actingAs($owner)
            ->patchJson(route('contacts.move', $contact), [
                'pipeline_stage_id' => $stageB->id,
            ]);

        $response->assertOk()
            ->assertJson([
                'ok' => true,
                'stage_id' => $stageB->id,
                'stage_name' => 'Committed',
            ]);

        $this->assertSame($stageB->id, $contact->fresh()->pipeline_stage_id);

        $log = ActivityLog::first();
        $this->assertNotNull($log);
        $this->assertSame($owner->id, $log->user_id);
        $this->assertSame('stage_changed', $log->event);
    }
}