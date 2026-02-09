<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Activités';

    public function form(Form $form): Form
    {
        return $form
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
                Forms\Components\RichEditor::make('body')
                    ->label('Détails')
                    ->columnSpanFull(),
                Forms\Components\Select::make('assigned_to')
                    ->label('Assigné à')
                    ->options(fn () => Filament::getTenant()->users()->pluck('name', 'users.id'))
                    ->searchable(),
                Forms\Components\DateTimePicker::make('due_at')
                    ->label('Échéance'),
            ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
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
                    ->limit(50),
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
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['workspace_id'] = Filament::getTenant()->id;
                        $data['created_by'] = auth()->id();
                        return $data;
                    }),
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
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
