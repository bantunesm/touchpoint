<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use App\Models\Opportunity;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ContactsRelationManager extends RelationManager
{
    protected static string $relationship = 'contacts';

    protected static ?string $title = 'Contacts';

    public function ownerOptions(): array
    {
        return $this->getOwnerRecord()
            ->workspace
            ->users()
            ->pluck('name', 'users.id')
            ->toArray();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('Prénom')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('last_name')
                    ->label('Nom')
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label('E-mail')
                    ->email()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->label('Téléphone')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom complet')
                    ->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('company')
                    ->label('Entreprise'),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->copyable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('pivot.role')
                    ->label('Rôle'),
                Tables\Columns\IconColumn::make('pivot.is_primary')
                    ->label('Principal')
                    ->boolean(),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->form(fn (Tables\Actions\AttachAction $action): array => [
                        $action->getRecordSelect(),
                        Forms\Components\TextInput::make('role')
                            ->label('Rôle'),
                        Forms\Components\Toggle::make('is_primary')
                            ->label('Contact principal'),
                    ]),
            ])
            ->actions([
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Créer des opportunités en masse
                    Tables\Actions\BulkAction::make('createOpportunities')
                        ->label('Créer opportunités')
                        ->icon('heroicon-o-currency-euro')
                        ->color('success')
                        ->form([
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
                                ->options(fn () => $this->ownerOptions())
                                ->default(fn () => auth()->id())
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $created = 0;

                            foreach ($records as $contact) {
                                // Vérifier qu'une opportunité n'existe pas déjà
                                $existing = Opportunity::where('contact_id', $contact->id)
                                    ->where('project_id', $this->getOwnerRecord()->id)
                                    ->where('status', 'open')
                                    ->exists();

                                if (!$existing) {
                                    Opportunity::create([
                                        'workspace_id' => $this->getOwnerRecord()->workspace_id,
                                        'project_id' => $this->getOwnerRecord()->id,
                                        'contact_id' => $contact->id,
                                        'owner_id' => $data['owner_id'],
                                        'title' => $contact->full_name,
                                        'amount' => $data['amount'] ?? 0,
                                        'probability' => $data['probability'] ?? 50,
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

                    Tables\Actions\DetachBulkAction::make(),
                ]),
            ]);
    }
}
