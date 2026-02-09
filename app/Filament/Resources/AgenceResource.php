<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgenceResource\Pages;
use App\Filament\Resources\AgenceResource\RelationManagers;
use App\Models\Agence;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AgenceResource extends Resource
{
    protected static ?string $model = Agence::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'Prospection';

    protected static ?string $modelLabel = 'Agence';

    protected static ?string $pluralModelLabel = 'Agences';

    public static function isScopedToTenant(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Une section pour les infos générales
                Forms\Components\Section::make('Informations Agence')
                    ->schema([
                        Forms\Components\TextInput::make('nom')
                            ->required()
                            ->placeholder('Ex: Agence Web Lyon'),

                        Forms\Components\TextInput::make('url_site')
                            ->label('URL du site')
                            ->url()
                            ->placeholder('https://...'),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->placeholder('contact@agence.com'),
                    ])->columns(2),

                // Une section pour le suivi commercial
                Forms\Components\Section::make('Suivi de Prospection')
                    ->schema([
                        Forms\Components\Select::make('statut')
                            ->options([
                                'A contacter' => 'A contacter',
                                'Contacté' => 'Contacté',
                                'Relancé' => 'Relancé',
                                'Réponse' => 'Réponse',
                                'Refusé' => 'Refusé',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\DatePicker::make('derniere_relance_le')
                            ->label('Date de dernière relance'),

                        Forms\Components\RichEditor::make('notes')
                            ->label('Historique des échanges')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')->searchable(),
                Tables\Columns\TextColumn::make('url_site')->copyable(), // Pratique pour ouvrir leur site
                Tables\Columns\BadgeColumn::make('statut')
                    ->colors([
                        'gray' => 'A contacter',
                        'warning' => 'Contacté',
                        'primary' => 'Relancé',
                        'success' => 'Réponse',
                        'danger' => 'Refusé',
                    ]),
                Tables\Columns\TextColumn::make('derniere_relance_le')->dateTime('d/m/Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statut')
                    ->options([
                        'A contacter' => 'A contacter',
                        'Contacté' => 'Contacté',
                        'Relancé' => 'Relancé',
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAgences::route('/'),
            'create' => Pages\CreateAgence::route('/create'),
            'edit' => Pages\EditAgence::route('/{record}/edit'),
        ];
    }
}
