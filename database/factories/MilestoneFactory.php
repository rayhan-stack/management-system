<?php

namespace Database\Factories;

use App\Models\Milestone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Milestone>
 */
class MilestoneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
        'status' => 'not_started', // Sesuai default di database kamu
        'description' => fake()->paragraph(),
        'start_date' => now(),
        'end_date' => now()->addMonths(1),
        // Mencari project yang ada, kalau tidak ada otomatis bikin baru
        'project_id' => \App\Models\Project::inRandomOrder()->first()?->id ?? \App\Models\Project::factory(),
        'created_at' => now(),
        'updated_at' => now(),
        ];
    }
}
