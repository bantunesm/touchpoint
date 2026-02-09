<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class InfluenceursImmobilierSeeder extends Seeder
{
    public function run(): void
    {
        $workspace = Workspace::where('name', 'Rentilot')->first();
        $project = Project::where('name', 'Feedback Influenceurs')->first();

        if (! $workspace || ! $project) {
            $this->command->error('Workspace "Rentilot" ou Project "Feedback Influenceurs" introuvable');

            return;
        }

        $influenceurs = [
            // Investissement & Formation
            [
                'first_name' => 'Yann',
                'last_name' => 'Darwin',
                'company' => 'Investissement Locatif',
                'email' => 'contact@yanndarwin.com',
                'job_title' => 'Expert Investissement Immobilier',
                'source' => 'linkedin',
                'notes' => 'Spécialiste de l\'investissement locatif, formations en ligne, très actif sur YouTube et Instagram. +200k abonnés.',
            ],
            [
                'first_name' => 'Jérémy',
                'last_name' => 'Elbaz',
                'company' => 'Elbaz Immobilier',
                'email' => 'contact@jeremyelbaz.com',
                'job_title' => 'Coach Investissement Immobilier',
                'source' => 'instagram',
                'notes' => 'Influenceur immobilier, coach en investissement locatif. Instagram: @jeremyelbaz_immo. Très populaire auprès des jeunes investisseurs.',
            ],
            [
                'first_name' => 'Julien',
                'last_name' => 'Bedouet',
                'company' => 'Patrimoine & Liberté',
                'email' => 'contact@patrimoineliberte.fr',
                'job_title' => 'Expert Patrimoine Immobilier',
                'source' => 'linkedin',
                'notes' => 'Stratégies d\'investissement immobilier, gestion de patrimoine. Chaîne YouTube éducative.',
            ],
            [
                'first_name' => 'Laura',
                'last_name' => 'Fréchette',
                'company' => 'Coach Immo',
                'email' => 'laura@coachimmo.fr',
                'job_title' => 'Coach Immobilier',
                'source' => 'instagram',
                'notes' => 'Coaching immobilier pour entrepreneurs et investisseurs. Présence Instagram et formations en ligne.',
            ],

            // Agents & Réseaux
            [
                'first_name' => 'Stéphane',
                'last_name' => 'Plaza',
                'company' => 'Stéphane Plaza Immobilier',
                'email' => 'contact@stephaneplaza-immobilier.com',
                'job_title' => 'Agent Immobilier & Animateur TV',
                'source' => 'other',
                'notes' => 'Figure emblématique de l\'immobilier français (M6). Réseau d\'agences national. Très médiatisé.',
            ],
            [
                'first_name' => 'Sandrine',
                'last_name' => 'Allonier',
                'company' => 'Propriétés Privées',
                'email' => 'contact@proprietes-privees.com',
                'job_title' => 'Mandataire Immobilier',
                'source' => 'linkedin',
                'notes' => 'Leader du mandataire immobilier en France, très actif sur les réseaux sociaux pro.',
            ],

            // Digital & Innovation
            [
                'first_name' => 'Alexandre',
                'last_name' => 'Dana',
                'company' => 'LiveMentor',
                'email' => 'alexandre@livementor.com',
                'job_title' => 'Entrepreneur & Investisseur',
                'source' => 'linkedin',
                'notes' => 'Parle régulièrement d\'investissement immobilier, entrepreneur connu. +100k followers LinkedIn.',
            ],
            [
                'first_name' => 'Raphaël',
                'last_name' => 'Vuibert',
                'company' => 'Immo2',
                'email' => 'rvuibert@immo2.fr',
                'job_title' => 'Expert PropTech',
                'source' => 'linkedin',
                'notes' => 'Spécialiste des nouvelles technologies immobilières, PropTech, transformation digitale du secteur.',
            ],

            // Créateurs de contenu
            [
                'first_name' => 'Matthieu',
                'last_name' => 'Stefani',
                'company' => 'Rentabiliweb Immo',
                'email' => 'contact@rentabiliwebimmo.fr',
                'job_title' => 'Expert Rentabilité Immobilière',
                'source' => 'website',
                'notes' => 'Analyse de rentabilité, data immobilière, outils pour investisseurs. Blog et formations.',
            ],
            [
                'first_name' => 'Benjamin',
                'last_name' => 'Lisan',
                'company' => 'Investir Jeune',
                'email' => 'contact@investirjeune.fr',
                'job_title' => 'Coach Jeunes Investisseurs',
                'source' => 'instagram',
                'notes' => 'Cible les jeunes investisseurs (18-35 ans), premiers pas dans l\'immobilier. TikTok et Instagram très actifs.',
            ],

            // Experts Techniques
            [
                'first_name' => 'Bruno',
                'last_name' => 'Leveque',
                'company' => 'Investis Immo',
                'email' => 'bruno@investisimmo.com',
                'job_title' => 'Expert LMNP/LMP',
                'source' => 'linkedin',
                'notes' => 'Spécialiste location meublée (LMNP/LMP), optimisation fiscale, stratégies avancées.',
            ],
            [
                'first_name' => 'Cédric',
                'last_name' => 'Annicette',
                'company' => 'Immopreneur',
                'email' => 'cedric@immopreneur.fr',
                'job_title' => 'Expert Rénovation & Marchand de biens',
                'source' => 'linkedin',
                'notes' => 'Achat-revente, rénovation, marchand de biens. Chaîne YouTube avec cas concrets.',
            ],

            // Influenceuses féminines
            [
                'first_name' => 'Marie',
                'last_name' => 'Coeurderoy',
                'company' => 'Investir au Féminin',
                'email' => 'marie@investiraufeminin.fr',
                'job_title' => 'Coach Investissement Féminin',
                'source' => 'instagram',
                'notes' => 'Cible les femmes investisseuses, communauté engagée, événements networking.',
            ],
            [
                'first_name' => 'Aurélie',
                'last_name' => 'Barrallon',
                'company' => 'Immo Boost',
                'email' => 'aurelie@immoboost.fr',
                'job_title' => 'Mentor Immobilier',
                'source' => 'instagram',
                'notes' => 'Coaching personnalisé, investissement responsable, éthique immobilière.',
            ],

            // Analystes & Data
            [
                'first_name' => 'Thomas',
                'last_name' => 'Lefebvre',
                'company' => 'Meilleurs Agents',
                'email' => 'tlefebvre@meilleursagents.com',
                'job_title' => 'Directeur Scientifique',
                'source' => 'linkedin',
                'notes' => 'Expert data immobilière, prix du m², analyses de marché. Très suivi par les pros.',
            ],
            [
                'first_name' => 'Guillaume',
                'last_name' => 'Martineau',
                'company' => 'SeLoger',
                'email' => 'gmartineau@seloger.com',
                'job_title' => 'Expert Marché Immobilier',
                'source' => 'linkedin',
                'notes' => 'Analyses de tendances, baromètre immobilier, interventions médias régulières.',
            ],

            // Coliving & Nouvelles tendances
            [
                'first_name' => 'Julien',
                'last_name' => 'Caillaud',
                'company' => 'Colonies',
                'email' => 'jcaillaud@colonies.co',
                'job_title' => 'Expert Coliving',
                'source' => 'linkedin',
                'notes' => 'Pionnier du coliving en France, nouvelles formes d\'habitat, urbanisme.',
            ],
            [
                'first_name' => 'Nicolas',
                'last_name' => 'Lesur',
                'company' => 'Masteos',
                'email' => 'nlesur@masteos.com',
                'job_title' => 'CEO Masteos',
                'source' => 'linkedin',
                'notes' => 'Startup investissement immobilier clé en main, levées de fonds importantes, média tech.',
            ],

            // Notaires & Juridique
            [
                'first_name' => 'Maître Thierry',
                'last_name' => 'Delesalle',
                'company' => 'Conseil Supérieur du Notariat',
                'email' => 'tdelesalle@notaires.fr',
                'job_title' => 'Notaire & Expert Immobilier',
                'source' => 'linkedin',
                'notes' => 'Aspects juridiques, succession, fiscalité. Interventions presse et conférences.',
            ],

            // Promoteurs & Neuf
            [
                'first_name' => 'François',
                'last_name' => 'Payelle',
                'company' => 'Kaufman & Broad',
                'email' => 'fpayelle@ketb.com',
                'job_title' => 'Expert Immobilier Neuf',
                'source' => 'linkedin',
                'notes' => 'Immobilier neuf, promotion immobilière, programmes résidentiels.',
            ],
        ];

        foreach ($influenceurs as $data) {
            $contact = Contact::create([
                'workspace_id' => $workspace->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'company' => $data['company'],
                'email' => $data['email'],
                'job_title' => $data['job_title'],
                'source' => $data['source'],
                'notes' => $data['notes'],
            ]);

            // Attacher au projet
            $project->contacts()->attach($contact->id, [
                'role' => 'influenceur',
                'is_primary' => false,
            ]);

            $this->command->info("✓ {$contact->full_name} ({$contact->company})");
        }

        $this->command->info('');
        $this->command->info('Total: '.count($influenceurs).' influenceurs importés dans le projet "'.$project->name.'"');
    }
}
