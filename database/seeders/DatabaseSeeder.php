<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Note;
use App\Models\PipelineStage;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['name' => 'New Inquiry', 'slug' => 'new-inquiry', 'sort_order' => 1, 'is_converted' => false],
            ['name' => 'Contacted', 'slug' => 'contacted', 'sort_order' => 2, 'is_converted' => false],
            ['name' => 'Meeting Scheduled', 'slug' => 'meeting-scheduled', 'sort_order' => 3, 'is_converted' => false],
            ['name' => 'Proposal / Pledge Sent', 'slug' => 'proposal-pledge-sent', 'sort_order' => 4, 'is_converted' => false],
            ['name' => 'Active Partner / Donor', 'slug' => 'active-partner-donor', 'sort_order' => 5, 'is_converted' => true],
        ];

        foreach ($stages as $stage) {
            PipelineStage::updateOrCreate(['slug' => $stage['slug']], $stage);
        }

        // 65 Contacts, 165 Notes, aur 130 Tasks generate karna
        $contacts = Contact::factory()->count(65)->create();

        foreach ($contacts as $contact) {
            Note::factory()->count(rand(2, 4))->create([
                'contact_id' => $contact->id,
            ]);

            Task::factory()->count(2)->create([
                'contact_id' => $contact->id,
                'pipeline_stage_id' => $contact->pipeline_stage_id,
            ]);
        }
    }
}