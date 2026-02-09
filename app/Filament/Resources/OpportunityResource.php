<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OpportunityResource\Pages;
use App\Models\Opportunity;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OpportunityResource extends Resource
{
    protected static ?string $model = Opportunity::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-euro';

    protected static ?string $navigationGroup = 'CRM';

    protected static ?string $modelLabel = 'Opportunité';

    protected static ?string $pluralModelLabel = 'Opportunités';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make("Détails de l'opportunité")
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('project_id')
                            ->label('Projet')
                            ->relationship('project', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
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
                    ])->columns(2),

                Forms\Components\Section::make('Pipeline')
                    ->schema([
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
                            ->live()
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
                        Forms\Components\DateTimePicker::make('closed_at')
                            ->label('Date de clôture')
                            ->visible(fn (Forms\Get $get) => in_array($get('status'), ['won', 'lost'])),
                        Forms\Components\Textarea::make('lost_reason')
                            ->label('Raison de la perte')
                            ->visible(fn (Forms\Get $get) => $get('status') === 'lost')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('project.name')
                    ->label('Projet')
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact.full_name')
                    ->label('Contact'),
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
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lead' => 'Lead',
                        'qualified' => 'Qualifié',
                        'proposal' => 'Proposition',
                        'negotiation' => 'Négociation',
                        'won' => 'Gagné',
                        'lost' => 'Perdu',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'info',
                        'won' => 'success',
                        'lost' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'Ouvert',
                        'won' => 'Gagné',
                        'lost' => 'Perdu',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Montant')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('probability')
                    ->label('Probabilité')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('expected_close_at')
                    ->label('Clôture prévue')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stage')
                    ->label('Étape')
                    ->options([
                        'lead' => 'Lead',
                        'qualified' => 'Qualifié',
                        'proposal' => 'Proposition',
                        'negotiation' => 'Négociation',
                        'won' => 'Gagné',
                        'lost' => 'Perdu',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'open' => 'Ouvert',
                        'won' => 'Gagné',
                        'lost' => 'Perdu',
                    ]),
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Projet')
                    ->relationship('project', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOpportunities::route('/'),
            'create' => Pages\CreateOpportunity::route('/create'),
            'edit' => Pages\EditOpportunity::route('/{record}/edit'),
        ];
    }
}
