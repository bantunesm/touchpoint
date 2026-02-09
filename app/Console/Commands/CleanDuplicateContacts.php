<?php

namespace App\Console\Commands;

use App\Models\Contact;
use App\Models\Workspace;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanDuplicateContacts extends Command
{
    protected $signature = 'contacts:clean-duplicates {--workspace= : ID du workspace (optionnel)}';

    protected $description = 'Supprime les contacts en double (même prénom + nom dans un workspace)';

    public function handle()
    {
        $workspaceId = $this->option('workspace');

        if ($workspaceId) {
            $workspaces = Workspace::where('id', $workspaceId)->get();
            if ($workspaces->isEmpty()) {
                $this->error("Workspace #{$workspaceId} introuvable.");
                return 1;
            }
        } else {
            $workspaces = Workspace::all();
        }

        $totalDeleted = 0;

        foreach ($workspaces as $workspace) {
            $this->info("🔍 Analyse du workspace : {$workspace->name}");

            // Trouver les doublons : regrouper par first_name + last_name
            $duplicates = Contact::select('first_name', 'last_name', DB::raw('COUNT(*) as count'))
                ->where('workspace_id', $workspace->id)
                ->whereNotNull('first_name')
                ->whereNotNull('last_name')
                ->groupBy('first_name', 'last_name')
                ->having('count', '>', 1)
                ->get();

            if ($duplicates->isEmpty()) {
                $this->comment("  ✓ Aucun doublon trouvé.");
                continue;
            }

            $this->warn("  ⚠️  {$duplicates->count()} groupes de doublons trouvés.");

            foreach ($duplicates as $duplicate) {
                // Récupérer tous les contacts avec ce nom
                $contacts = Contact::where('workspace_id', $workspace->id)
                    ->where('first_name', $duplicate->first_name)
                    ->where('last_name', $duplicate->last_name)
                    ->orderBy('created_at', 'desc')
                    ->get();

                // Garder le plus récent (premier de la liste)
                $toKeep = $contacts->first();
                $toDelete = $contacts->skip(1);

                $this->line("  📌 {$toKeep->full_name} : conserve le plus récent (ID {$toKeep->id}), supprime " . $toDelete->count() . " doublon(s)");

                foreach ($toDelete as $contact) {
                    $contact->delete();
                    $totalDeleted++;
                }
            }
        }

        if ($totalDeleted > 0) {
            $this->info("\n✅ {$totalDeleted} contact(s) en double supprimé(s).");
        } else {
            $this->info("\n✅ Aucun doublon à nettoyer.");
        }

        return 0;
    }
}
