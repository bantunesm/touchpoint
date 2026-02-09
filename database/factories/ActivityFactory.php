<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Activity> */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['note', 'call', 'email', 'task', 'meeting']);
        $isTask = $type === 'task';
        $dueAt = $isTask ? fake()->dateTimeBetween('-7 days', '+14 days') : null;

        return [
            'workspace_id' => Workspace::factory(),
            'type' => $type,
            'title' => match ($type) {
                'note' => fake('fr_FR')->sentence(4),
                'call' => 'Appel - ' . fake('fr_FR')->sentence(3),
                'email' => 'Email - ' . fake('fr_FR')->sentence(3),
                'task' => fake('fr_FR')->sentence(5),
                'meeting' => 'Réunion - ' . fake('fr_FR')->sentence(3),
            },
            'body' => fake('fr_FR')->optional(0.6)->paragraph(),
            'due_at' => $dueAt,
            'completed_at' => $isTask && fake()->boolean(40) ? fake()->dateTimeBetween('-7 days', 'now') : null,
        ];
    }
}
