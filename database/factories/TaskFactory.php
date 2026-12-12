<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\PipelineStage;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $titles = [
            'Send annual impact report PDF',
            'Schedule introductory phone call',
            'Confirm sponsorship pledge amount',
            'Arrange school orientation visit',
            'Follow up on volunteer onboarding form',
            'Send thank-you receipt and tax certificate',
        ];

        return [
            'contact_id' => Contact::inRandomOrder()->value('id') ?? 1,
            'pipeline_stage_id' => PipelineStage::inRandomOrder()->value('id'),
            'title' => fake()->randomElement($titles),
            'due_date' => fake()->dateTimeBetween('-10 days', '+25 days')->format('Y-m-d'),
            'status' => fake()->randomElement(['pending', 'in_progress', 'completed']),
        ];
    }
}