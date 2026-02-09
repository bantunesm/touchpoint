<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentActivityWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Activité récente';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Activity::query()
                    ->where('workspace_id', Filament::getTenant()?->id)
                    ->with(['project:id,name', 'author:id,name'])
                    ->latest('created_at')
                    ->limit(10)
            )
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
                    ->limit(40),
                Tables\Columns\TextColumn::make('project.name')
                    ->label('Projet'),
                Tables\Columns\TextColumn::make('author.name')
                    ->label('Auteur'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->since(),
            ])
            ->paginated(false);
    }
}
