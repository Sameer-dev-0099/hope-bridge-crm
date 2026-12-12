<?php

namespace Database\Factories;

use App\Models\PipelineStage;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['donor_family', 'volunteer', 'school_partner']);
        $cities = ['Islamabad', 'Rawalpindi', 'Lahore', 'Karachi', 'Peshawar', 'Multan'];

        return [
            'pipeline_stage_id' => PipelineStage::inRandomOrder()->value('id') ?? 1,
            'contact_type' => $type,
            'full_name' => fake()->name(),
            'organization_name' => $type === 'school_partner'
                ? fake()->randomElement(['Al-Huda Public School', 'Beaconhouse Campus', 'City Grammar School', 'Roots Academy'])
                : ($type === 'donor_family' ? fake()->lastName() . ' Family' : null),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '03' . fake()->numerify('#########'),
            'city' => fake()->randomElement($cities),
        ];
    }
}