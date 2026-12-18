<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\PipelineStage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createStage(string $name = 'New Inquiry', string $slug = 'new-inquiry', int $order = 1): PipelineStage
    {
        return PipelineStage::create([
            'name' => $name,
            'slug' => $slug,
            'sort_order' => $order,
            'is_converted' => false,
        ]);
    }

    public function test_fundraiser_cannot_edit_or_update_another_fundraisers_contact(): void
    {
        $stage = $this->createStage();

        $fundraiserOne = User::factory()->create(['role' => 'fundraiser']);
        $fundraiserTwo = User::factory()->create(['role' => 'fundraiser']);

        $contactOwnedByOne = Contact::factory()->create([
            'user_id' => $fundraiserOne->id,
            'pipeline_stage_id' => $stage->id,
            'full_name' => 'Amina Khan',
            'contact_type' => 'donor_family',
        ]);

        $responseEdit = $this->actingAs($fundraiserTwo)
            ->get(route('contacts.edit', $contactOwnedByOne));

        $responseEdit->assertForbidden();

        $responseUpdate = $this->actingAs($fundraiserTwo)
            ->put(route('contacts.update', $contactOwnedByOne), [
                'full_name' => 'Unauthorized Name Change',
                'pipeline_stage_id' => $stage->id,
                'contact_type' => 'donor_family',
            ]);

        $responseUpdate->assertForbidden();

        $this->assertDatabaseHas('contacts', [
            'id' => $contactOwnedByOne->id,
            'full_name' => 'Amina Khan',
        ]);
    }

    public function test_owner_and_admin_can_update_contact(): void
    {
        $stage = $this->createStage();

        $fundraiser = User::factory()->create(['role' => 'fundraiser']);
        $admin = User::factory()->create(['role' => 'admin']);

        $contact = Contact::factory()->create([
            'user_id' => $fundraiser->id,
            'pipeline_stage_id' => $stage->id,
            'full_name' => 'Original Name',
            'contact_type' => 'volunteer',
        ]);

        $this->actingAs($fundraiser)
            ->put(route('contacts.update', $contact), [
                'full_name' => 'Updated By Owner',
                'pipeline_stage_id' => $stage->id,
                'contact_type' => 'volunteer',
            ])
            ->assertRedirect(route('contacts.show', $contact));

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'full_name' => 'Updated By Owner',
        ]);

        $this->actingAs($admin)
            ->put(route('contacts.update', $contact), [
                'full_name' => 'Updated By Admin',
                'pipeline_stage_id' => $stage->id,
                'contact_type' => 'school_partner',
            ])
            ->assertRedirect(route('contacts.show', $contact));

        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'full_name' => 'Updated By Admin',
            'contact_type' => 'school_partner',
        ]);
    }

    public function test_contacts_can_be_searched_and_filtered(): void
    {
        $stageA = $this->createStage('New Inquiry', 'new-inquiry', 1);
        $stageB = $this->createStage('Meeting Scheduled', 'meeting-scheduled', 2);
        $user = User::factory()->create(['role' => 'fundraiser']);

        Contact::factory()->create([
            'user_id' => $user->id,
            'pipeline_stage_id' => $stageA->id,
            'contact_type' => 'donor_family',
            'full_name' => 'Bilal Ahmed',
            'city' => 'Islamabad',
        ]);

        Contact::factory()->create([
            'user_id' => $user->id,
            'pipeline_stage_id' => $stageB->id,
            'contact_type' => 'school_partner',
            'full_name' => 'Beaconhouse West',
            'city' => 'Rawalpindi',
        ]);

        $response = $this->actingAs($user)
            ->get(route('contacts.index', [
                'search' => 'Bilal',
                'contact_type' => 'donor_family',
                'pipeline_stage_id' => $stageA->id,
            ]));

        $response->assertOk()
            ->assertSee('Bilal Ahmed')
            ->assertDontSee('Beaconhouse West');
    }

    public function test_contact_validation_and_adding_note_work(): void
    {
        $stage = $this->createStage();
        $user = User::factory()->create(['role' => 'fundraiser']);

        // Missing full_name and invalid email should fail validation
        $this->actingAs($user)
            ->post(route('contacts.store'), [
                'full_name' => '',
                'email' => 'not-an-email',
                'pipeline_stage_id' => $stage->id,
                'contact_type' => 'volunteer',
            ])
            ->assertSessionHasErrors(['full_name', 'email']);

        // Valid contact creation
        $this->actingAs($user)
            ->post(route('contacts.store'), [
                'full_name' => 'Zainab Tariq',
                'email' => 'zainab@example.org',
                'pipeline_stage_id' => $stage->id,
                'contact_type' => 'volunteer',
                'city' => 'Rawalpindi',
            ])
            ->assertRedirect();

        $contact = Contact::where('full_name', 'Zainab Tariq')->firstOrFail();
        $this->assertEquals($user->id, $contact->user_id);

        // Empty note should fail validation
        $this->actingAs($user)
            ->post(route('contacts.notes.store', $contact), [
                'body' => '',
            ])
            ->assertSessionHasErrors(['body']);

        // Valid note creation
        $this->actingAs($user)
            ->post(route('contacts.notes.store', $contact), [
                'body' => 'Spoke on phone; confirmed weekend volunteering availability.',
            ])
            ->assertRedirect(route('contacts.show', $contact));

        $this->assertDatabaseHas('notes', [
            'contact_id' => $contact->id,
            'body' => 'Spoke on phone; confirmed weekend volunteering availability.',
        ]);
    }
}