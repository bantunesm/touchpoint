<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Contact> */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'first_name' => fake('fr_FR')->firstName(),
            'last_name' => fake('fr_FR')->lastName(),
            'company' => fake('fr_FR')->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake('fr_FR')->phoneNumber(),
            'job_title' => fake('fr_FR')->jobTitle(),
            'source' => fake()->randomElement(['website', 'referral', 'linkedin', 'cold_outreach', 'event', 'other']),
            'notes' => fake('fr_FR')->optional(0.5)->paragraph(),
            'last_contacted_at' => fake()->optional(0.7)->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
