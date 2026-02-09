<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityResource\Pages;
use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Suivi';

    protected static ?string $modelLabel = 'Activité';

    protected static ?string $pluralModelLabel = 'Activités';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make("Détails de l'activité")
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->label('Type')
                            ->options([
                                'note' => 'Note',
                                'call' => 'Appel',
                                'email' => 'E-mail',
                                'task' => 'Tâche',
                                'meeting' => 'Réunion',
                            ])
                            ->required()
                            ->native(false),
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
                        Forms\Components\Select::make('assigned_to')
                            ->label('Assigné à')
                            ->options(fn () => Filament::getTenant()->users()->pluck('name', 'users.id'))
                            ->default(fn () => auth()->id())
                            ->searchable(),
                        Forms\Components\RichEditor::make('body')
                            ->label('Détails')
                            ->columnSpanFull(),
                        Forms\Components\DateTimePicker::make('due_at')
                            ->label('Échéance'),
                        Forms\Components\DateTimePicker::make('completed_at')
                            ->label('Terminée le'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->icon(fn (string $state): string => match ($state) {
                        'note' => 'heroicon-o-document-text',
                        'call' => 'heroicon-o-phone',
                        'email' => 'heroicon-o-envelope',
                        'task' => 'heroicon-o-check-circle',
                        'meeting' => 'heroicon-o-calendar-days',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'note' => 'gray',
                        'call' => 'info',
                        'email' => 'primary',
                        'task' => 'success',
                        'meeting' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'note' => 'Note',
                        'call' => 'Appel',
                        'email' => 'E-mail',
                        'task' => 'Tâche',
                        'meeting' => 'Réunion',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('project.name')
                    ->label('Projet')
                    ->sortable(),
                Tables\Columns\TextColumn::make('assignee.name')
                    ->label('Assigné à'),
                Tables\Columns\TextColumn::make('due_at')
                    ->label('Échéance')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->color(fn ($record) => $record->due_at?->isPast() && ! $record->completed_at ? 'danger' : null),
                Tables\Columns\IconColumn::make('is_completed')
                    ->label('Terminée')
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->completed_at !== null),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'note' => 'Note',
                        'call' => 'Appel',
                        'email' => 'E-mail',
                        'task' => 'Tâche',
                        'meeting' => 'Réunion',
                    ]),
                Tables\Filters\TernaryFilter::make('completed')
                    ->label('Statut')
                    ->placeholder('Toutes')
                    ->trueLabel('Terminées')
                    ->falseLabel('En cours')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('completed_at'),
                        false: fn ($query) => $query->whereNull('completed_at'),
                    ),
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Projet')
                    ->relationship('project', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('toggleComplete')
                    ->label(fn ($record) => $record->completed_at ? 'Rouvrir' : 'Terminer')
                    ->icon(fn ($record) => $record->completed_at ? 'heroicon-o-arrow-path' : 'heroicon-o-check')
                    ->color(fn ($record) => $record->completed_at ? 'warning' : 'success')
                    ->action(fn ($record) => $record->update([
                        'completed_at' => $record->completed_at ? null : now(),
                    ])),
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
            'index' => Pages\ListActivities::route('/'),
            'create' => Pages\CreateActivity::route('/create'),
            'edit' => Pages\EditActivity::route('/{record}/edit'),
        ];
    }
}
