<?php

namespace Database\Factories;

use App\Models\Opportunity;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Opportunity> */
class OpportunityFactory extends Factory
{
    protected $model = Opportunity::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['open', 'open', 'open', 'won', 'lost']);
        $stage = match ($status) {
            'won' => 'won',
            'lost' => 'lost',
            default => fake()->randomElement(['lead', 'qualified', 'proposal', 'negotiation']),
        };

        return [
            'workspace_id' => Workspace::factory(),
            'title' => fake('fr_FR')->catchPhrase(),
            'stage' => $stage,
            'status' => $status,
            'amount' => fake()->randomFloat(2, 500, 50000),
            'probability' => match ($stage) {
                'lead' => fake()->numberBetween(5, 20),
                'qualified' => fake()->numberBetween(20, 50),
                'proposal' => fake()->numberBetween(50, 75),
                'negotiation' => fake()->numberBetween(75, 95),
                'won' => 100,
                'lost' => 0,
                default => 10,
            },
            'expected_close_at' => fake()->dateTimeBetween('now', '+6 months'),
            'closed_at' => in_array($status, ['won', 'lost']) ? fake()->dateTimeBetween('-3 months', 'now') : null,
            'lost_reason' => $status === 'lost' ? fake('fr_FR')->sentence() : null,
        ];
    }
}
