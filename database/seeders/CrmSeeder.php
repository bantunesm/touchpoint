<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Opportunity;
use App\Models\Project;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class CrmSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@touchpoint.test',
        ]);

        $member = User::factory()->create([
            'name' => 'Collaborateur',
            'email' => 'collab@touchpoint.test',
        ]);

        // Workspace
        $workspace = Workspace::factory()->create([
            'name' => 'Mon Agence',
            'slug' => 'mon-agence',
            'owner_id' => $admin->id,
        ]);

        $workspace->users()->attach($admin->id, ['role' => 'owner']);
        $workspace->users()->attach($member->id, ['role' => 'member']);

        // Projects
        $projects = Project::factory(6)->create([
            'workspace_id' => $workspace->id,
        ]);

        // Attach users to projects
        $projects->each(function (Project $project) use ($admin, $member) {
            $project->users()->attach($admin->id, ['role' => 'manager']);
            if (fake()->boolean(70)) {
                $project->users()->attach($member->id, ['role' => 'contributor']);
            }
        });

        // Contacts
        $contacts = Contact::factory(15)->create([
            'workspace_id' => $workspace->id,
        ]);

        // Attach contacts to projects
        $projects->each(function (Project $project) use ($contacts) {
            $projectContacts = $contacts->random(fake()->numberBetween(2, 5));
            $first = true;
            foreach ($projectContacts as $contact) {
                $project->contacts()->attach($contact->id, [
                    'role' => fake()->randomElement(['client', 'partenaire', 'fournisseur', null]),
                    'is_primary' => $first,
                ]);
                $first = false;
            }
        });

        // Opportunities
        $projects->each(function (Project $project) use ($workspace, $contacts, $admin, $member) {
            $count = fake()->numberBetween(1, 3);
            for ($i = 0; $i < $count; $i++) {
                Opportunity::factory()->create([
                    'workspace_id' => $workspace->id,
                    'project_id' => $project->id,
                    'contact_id' => $contacts->random()->id,
                    'owner_id' => fake()->randomElement([$admin->id, $member->id]),
                ]);
            }
        });

        // Activities
        $types = ['note', 'call', 'email', 'task', 'meeting'];
        $projects->each(function (Project $project) use ($workspace, $admin, $member, $types) {
            $count = fake()->numberBetween(5, 10);
            for ($i = 0; $i < $count; $i++) {
                Activity::factory()->create([
                    'workspace_id' => $workspace->id,
                    'project_id' => $project->id,
                    'created_by' => fake()->randomElement([$admin->id, $member->id]),
                    'assigned_to' => fake()->optional(0.6)->randomElement([$admin->id, $member->id]),
                ]);
            }
        });
    }
}
