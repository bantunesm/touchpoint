<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['active', 'active', 'active', 'on_hold', 'completed', 'archived']);

        return [
            'workspace_id' => Workspace::factory(),
            'name' => fake('fr_FR')->catchPhrase(),
            'code' => strtoupper(fake()->bothify('PRJ-####')),
            'description' => fake('fr_FR')->paragraph(),
            'status' => $status,
            'progress_percent' => match ($status) {
                'completed' => 100,
                'active' => fake()->numberBetween(10, 90),
                default => fake()->numberBetween(0, 50),
            },
            'starts_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'ends_at' => fake()->dateTimeBetween('now', '+6 months'),
            'last_activity_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
