<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        $notes = [
            'Called to discuss monthly sponsorship options; requested program brochure via email.',
            'Follow-up meeting held regarding upcoming winter relief drive and volunteer availability.',
            'Confirmed interest in supporting 3 students for the upcoming academic semester.',
            'School principal requested a campus visit next week to finalize partnership terms.',
            'Donor family shared updated contact details and asked for quarterly impact reports.',
        ];

        return [
            'contact_id' => Contact::inRandomOrder()->value('id') ?? 1,
            'body' => fake()->randomElement($notes) . ' ' . fake()->sentence(),
        ];
    }
}