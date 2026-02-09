<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OpportunitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'opportunities';

    protected static ?string $title = 'Opportunités';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('contact_id')
                    ->label('Contact')
                    ->relationship('contact', 'first_name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->full_name)
                    ->searchable(['first_name', 'last_name', 'company'])
                    ->preload(),
                Forms\Components\Select::make('owner_id')
                    ->label('Responsable')
                    ->options(fn () => Filament::getTenant()->users()->pluck('name', 'users.id'))
                    ->searchable(),
                Forms\Components\Select::make('stage')
                    ->label('Étape')
                    ->options([
                        'lead' => 'Lead',
                        'qualified' => 'Qualifié',
                        'proposal' => 'Proposition',
                        'negotiation' => 'Négociation',
                        'won' => 'Gagné',
                        'lost' => 'Perdu',
                    ])
                    ->default('lead')
                    ->required()
                    ->native(false),
                Forms\Components\Select::make('status')
                    ->label('Statut')
                    ->options([
                        'open' => 'Ouvert',
                        'won' => 'Gagné',
                        'lost' => 'Perdu',
                    ])
                    ->default('open')
                    ->required()
                    ->native(false),
                Forms\Components\TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->prefix('€'),
                Forms\Components\TextInput::make('probability')
                    ->label('Probabilité')
                    ->numeric()
                    ->suffix('%')
                    ->minValue(0)
                    ->maxValue(100),
                Forms\Components\DatePicker::make('expected_close_at')
                    ->label('Clôture prévue'),
            ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('stage')
                    ->label('Étape')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lead' => 'gray',
                        'qualified' => 'info',
                        'proposal' => 'warning',
                        'negotiation' => 'primary',
                        'won' => 'success',
                        'lost' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'info',
                        'won' => 'success',
                        'lost' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Montant')
                    ->money('EUR'),
                Tables\Columns\TextColumn::make('probability')
                    ->label('Probabilité')
                    ->suffix('%'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['workspace_id'] = Filament::getTenant()->id;
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
