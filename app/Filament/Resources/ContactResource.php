<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Filament\Resources\ContactResource\RelationManagers;
use App\Models\Activity;
use App\Models\Contact;
use App\Models\Opportunity;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'CRM';

    protected static ?string $modelLabel = 'Contact';

    protected static ?string $pluralModelLabel = 'Contacts';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'first_name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identité')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->label('Prénom')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('last_name')
                            ->label('Nom')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('company')
                            ->label('Entreprise')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('job_title')
                            ->label('Poste')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Coordonnées')
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\Select::make('source')
                            ->label('Source')
                            ->options([
                                'website' => 'Site web',
                                'referral' => 'Recommandation',
                                'linkedin' => 'LinkedIn',
                                'instagram' => 'Instagram',
                                'cold_outreach' => 'Prospection',
                                'event' => 'Événement',
                                'other' => 'Autre',
                            ])
                            ->native(false),
                        Forms\Components\TagsInput::make('tags')
                            ->label('Tags')
                            ->suggestions([
                                'influenceur',
                                'lead chaud',
                                'lead froid',
                                'partenaire',
                                'client',
                                'prescripteur',
                                'vip',
                                'relancer',
                            ]),
                    ])->columns(2),

                Forms\Components\Section::make('Notes')
                    ->schema([
                        Forms\Components\RichEditor::make('notes')
                            ->label('Notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom complet')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(['first_name']),
                Tables\Columns\TextColumn::make('company')
                    ->label('Entreprise')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->copyable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('job_title')
                    ->label('Poste')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('source')
                    ->label('Source')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'website' => 'Site web',
                        'referral' => 'Recommandation',
                        'linkedin' => 'LinkedIn',
                        'instagram' => 'Instagram',
                        'cold_outreach' => 'Prospection',
                        'event' => 'Événement',
                        'other' => 'Autre',
                        default => $state ?? '',
                    }),
                Tables\Columns\TextColumn::make('tags')
                    ->label('Tags')
                    ->badge()
                    ->separator(','),
                Tables\Columns\TextColumn::make('projects_count')
                    ->label('Projets')
                    ->counts('projects')
                    ->sortable(),
                Tables\Columns\TextColumn::make('last_contacted_at')
                    ->label('Dernier contact')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('source')
                    ->label('Source')
                    ->options([
                        'website' => 'Site web',
                        'referral' => 'Recommandation',
                        'linkedin' => 'LinkedIn',
                        'instagram' => 'Instagram',
                        'cold_outreach' => 'Prospection',
                        'event' => 'Événement',
                        'other' => 'Autre',
                    ]),
                Tables\Filters\Filter::make('tag')
                    ->form([
                        Forms\Components\TextInput::make('tag')
                            ->label('Tag')
                            ->placeholder('ex: influenceur'),
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['tag']) {
                            $query->whereJsonContains('tags', $data['tag']);
                        }
                    }),
            ])
            ->actions([
                // B. Opportunité rapide
                Tables\Actions\Action::make('quickOpportunity')
                    ->label('Opportunité')
                    ->icon('heroicon-o-currency-euro')
                    ->color('success')
                    ->form([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('project_id')
                            ->label('Projet')
                            ->relationship('projects', 'name')
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('amount')
                            ->label('Montant')
                            ->numeric()
                            ->prefix('€'),
                    ])
                    ->action(function (Contact $record, array $data) {
                        Opportunity::create([
                            'workspace_id' => Filament::getTenant()->id,
                            'project_id' => $data['project_id'],
                            'contact_id' => $record->id,
                            'owner_id' => auth()->id(),
                            'title' => $data['title'],
                            'amount' => $data['amount'],
                            'stage' => 'lead',
                            'status' => 'open',
                        ]);
                        Notification::make()->title('Opportunité créée')->success()->send();
                    }),

                // C. Workflow standard
                Tables\Actions\Action::make('startWorkflow')
                    ->label('Workflow')
                    ->icon('heroicon-o-play')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('project_id')
                            ->label('Projet')
                            ->relationship('projects', 'name')
                            ->preload()
                            ->required(),
                    ])
                    ->action(function (Contact $record, array $data) {
                        $tenantId = Filament::getTenant()->id;
                        $userId = auth()->id();

                        Activity::create([
                            'workspace_id' => $tenantId,
                            'project_id' => $data['project_id'],
                            'created_by' => $userId,
                            'assigned_to' => $userId,
                            'type' => 'email',
                            'title' => "Premier contact - {$record->full_name}",
                            'body' => "Envoyer un email de présentation à {$record->full_name}" . ($record->email ? " ({$record->email})" : ''),
                            'due_at' => now(),
                            'related_type' => Contact::class,
                            'related_id' => $record->id,
                        ]);

                        Activity::create([
                            'workspace_id' => $tenantId,
                            'project_id' => $data['project_id'],
                            'created_by' => $userId,
                            'assigned_to' => $userId,
                            'type' => 'task',
                            'title' => "Relance - {$record->full_name}",
                            'body' => "Relancer si pas de réponse au premier email.",
                            'due_at' => now()->addDays(7),
                            'related_type' => Contact::class,
                            'related_id' => $record->id,
                        ]);

                        Activity::create([
                            'workspace_id' => $tenantId,
                            'project_id' => $data['project_id'],
                            'created_by' => $userId,
                            'assigned_to' => $userId,
                            'type' => 'call',
                            'title' => "Appel de suivi - {$record->full_name}",
                            'body' => "Appeler pour valider l'intérêt et planifier un RDV.",
                            'due_at' => now()->addDays(14),
                            'related_type' => Contact::class,
                            'related_id' => $record->id,
                        ]);

                        $record->update(['last_contacted_at' => now()]);

                        Notification::make()
                            ->title('Workflow lancé')
                            ->body('3 tâches créées : Email (J), Relance (J+7), Appel (J+14)')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // A. Action en masse : noter un contact
                    Tables\Actions\BulkAction::make('bulkNote')
                        ->label('Ajouter une note')
                        ->icon('heroicon-o-document-text')
                        ->form([
                            Forms\Components\Select::make('project_id')
                                ->label('Projet')
                                ->options(fn () => \App\Models\Project::where('workspace_id', Filament::getTenant()->id)->pluck('name', 'id'))
                                ->required(),
                            Forms\Components\Textarea::make('body')
                                ->label('Note')
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            foreach ($records as $contact) {
                                Activity::create([
                                    'workspace_id' => Filament::getTenant()->id,
                                    'project_id' => $data['project_id'],
                                    'created_by' => auth()->id(),
                                    'type' => 'note',
                                    'title' => "Note - {$contact->full_name}",
                                    'body' => $data['body'],
                                    'related_type' => Contact::class,
                                    'related_id' => $contact->id,
                                ]);
                            }
                            Notification::make()
                                ->title(count($records) . ' notes créées')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    // A. Action en masse : email groupé
                    Tables\Actions\BulkAction::make('bulkEmail')
                        ->label('Créer tâche email')
                        ->icon('heroicon-o-envelope')
                        ->form([
                            Forms\Components\Select::make('project_id')
                                ->label('Projet')
                                ->options(fn () => \App\Models\Project::where('workspace_id', Filament::getTenant()->id)->pluck('name', 'id'))
                                ->required(),
                            Forms\Components\Textarea::make('body')
                                ->label('Sujet / contenu')
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            foreach ($records as $contact) {
                                Activity::create([
                                    'workspace_id' => Filament::getTenant()->id,
                                    'project_id' => $data['project_id'],
                                    'created_by' => auth()->id(),
                                    'assigned_to' => auth()->id(),
                                    'type' => 'email',
                                    'title' => "Email à {$contact->full_name}",
                                    'body' => $data['body'],
                                    'due_at' => now(),
                                    'related_type' => Contact::class,
                                    'related_id' => $contact->id,
                                ]);
                            }
                            Notification::make()
                                ->title(count($records) . ' tâches email créées')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    // A. Action en masse : lancer workflow
                    Tables\Actions\BulkAction::make('bulkWorkflow')
                        ->label('Lancer workflow')
                        ->icon('heroicon-o-play')
                        ->color('warning')
                        ->form([
                            Forms\Components\Select::make('project_id')
                                ->label('Projet')
                                ->options(fn () => \App\Models\Project::where('workspace_id', Filament::getTenant()->id)->pluck('name', 'id'))
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $tenantId = Filament::getTenant()->id;
                            $userId = auth()->id();
                            $count = 0;

                            foreach ($records as $contact) {
                                Activity::create([
                                    'workspace_id' => $tenantId,
                                    'project_id' => $data['project_id'],
                                    'created_by' => $userId,
                                    'assigned_to' => $userId,
                                    'type' => 'email',
                                    'title' => "Premier contact - {$contact->full_name}",
                                    'due_at' => now(),
                                    'related_type' => Contact::class,
                                    'related_id' => $contact->id,
                                ]);
                                Activity::create([
                                    'workspace_id' => $tenantId,
                                    'project_id' => $data['project_id'],
                                    'created_by' => $userId,
                                    'assigned_to' => $userId,
                                    'type' => 'task',
                                    'title' => "Relance - {$contact->full_name}",
                                    'due_at' => now()->addDays(7),
                                    'related_type' => Contact::class,
                                    'related_id' => $contact->id,
                                ]);
                                Activity::create([
                                    'workspace_id' => $tenantId,
                                    'project_id' => $data['project_id'],
                                    'created_by' => $userId,
                                    'assigned_to' => $userId,
                                    'type' => 'call',
                                    'title' => "Appel de suivi - {$contact->full_name}",
                                    'due_at' => now()->addDays(14),
                                    'related_type' => Contact::class,
                                    'related_id' => $contact->id,
                                ]);
                                $contact->update(['last_contacted_at' => now()]);
                                $count++;
                            }

                            Notification::make()
                                ->title("Workflow lancé pour {$count} contacts")
                                ->body(($count * 3) . ' tâches créées au total')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    // F. Tags en masse
                    Tables\Actions\BulkAction::make('bulkTag')
                        ->label('Ajouter un tag')
                        ->icon('heroicon-o-tag')
                        ->form([
                            Forms\Components\TagsInput::make('tags')
                                ->label('Tags à ajouter')
                                ->suggestions([
                                    'influenceur', 'lead chaud', 'lead froid',
                                    'partenaire', 'client', 'vip', 'relancer',
                                ]),
                        ])
                        ->action(function (Collection $records, array $data) {
                            foreach ($records as $contact) {
                                $existingTags = $contact->tags ?? [];
                                $newTags = array_unique(array_merge($existingTags, $data['tags']));
                                $contact->update(['tags' => $newTags]);
                            }
                            Notification::make()
                                ->title('Tags ajoutés à ' . count($records) . ' contacts')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    // I. Attacher à un projet en masse
                    Tables\Actions\BulkAction::make('bulkAttachProject')
                        ->label('Attacher à un projet')
                        ->icon('heroicon-o-folder-plus')
                        ->color('info')
                        ->form([
                            Forms\Components\Select::make('project_id')
                                ->label('Projet')
                                ->options(fn () => \App\Models\Project::where('workspace_id', Filament::getTenant()->id)->pluck('name', 'id'))
                                ->required()
                                ->searchable(),
                            Forms\Components\TextInput::make('role')
                                ->label('Rôle')
                                ->placeholder('Ex: influenceur, partenaire, client...')
                                ->default('contact'),
                            Forms\Components\Toggle::make('is_primary')
                                ->label('Contact principal')
                                ->default(false),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $project = \App\Models\Project::find($data['project_id']);
                            $attached = 0;

                            foreach ($records as $contact) {
                                // Vérifier si déjà attaché
                                if (!$project->contacts()->where('contact_id', $contact->id)->exists()) {
                                    $project->contacts()->attach($contact->id, [
                                        'role' => $data['role'],
                                        'is_primary' => $data['is_primary'],
                                    ]);
                                    $attached++;
                                }
                            }

                            Notification::make()
                                ->title("{$attached} contact(s) attaché(s) au projet \"{$project->name}\"")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    // J. Créer des opportunités en masse
                    Tables\Actions\BulkAction::make('bulkCreateOpportunities')
                        ->label('Créer opportunités')
                        ->icon('heroicon-o-currency-euro')
                        ->color('success')
                        ->form([
                            Forms\Components\Select::make('project_id')
                                ->label('Projet')
                                ->options(fn () => \App\Models\Project::where('workspace_id', Filament::getTenant()->id)->pluck('name', 'id'))
                                ->required()
                                ->searchable(),
                            Forms\Components\TextInput::make('amount')
                                ->label('Montant')
                                ->numeric()
                                ->prefix('€')
                                ->required(),
                            Forms\Components\TextInput::make('probability')
                                ->label('Probabilité (%)')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->default(50),
                            Forms\Components\Select::make('owner_id')
                                ->label('Responsable')
                                ->options(fn () => Filament::getTenant()->users()->pluck('name', 'users.id'))
                                ->default(fn () => auth()->id())
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $created = 0;

                            foreach ($records as $contact) {
                                // Vérifier qu'une opportunité n'existe pas déjà
                                $existing = \App\Models\Opportunity::where('contact_id', $contact->id)
                                    ->where('project_id', $data['project_id'])
                                    ->where('status', 'open')
                                    ->exists();

                                if (!$existing) {
                                    \App\Models\Opportunity::create([
                                        'workspace_id' => Filament::getTenant()->id,
                                        'project_id' => $data['project_id'],
                                        'contact_id' => $contact->id,
                                        'owner_id' => $data['owner_id'],
                                        'title' => $contact->full_name,
                                        'amount' => $data['amount'],
                                        'probability' => $data['probability'],
                                        'stage' => 'lead',
                                        'status' => 'open',
                                    ]);
                                    $created++;
                                }
                            }

                            Notification::make()
                                ->title("{$created} opportunité(s) créée(s)")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ProjectsRelationManager::class,
            RelationManagers\OpportunitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit' => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
