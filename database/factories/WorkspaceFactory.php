<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Workspace> */
class WorkspaceFactory extends Factory
{
    protected $model = Workspace::class;

    public function definition(): array
    {
        $name = fake('fr_FR')->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake('fr_FR')->sentence(),
            'owner_id' => User::factory(),
        ];
    }
}
