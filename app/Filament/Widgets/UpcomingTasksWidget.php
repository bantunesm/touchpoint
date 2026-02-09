<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingTasksWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Tâches à venir';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Activity::query()
                    ->where('workspace_id', Filament::getTenant()?->id)
                    ->where('type', 'task')
                    ->whereNull('completed_at')
                    ->whereNotNull('due_at')
                    ->where('due_at', '<=', now()->addDays(14))
                    ->with(['project:id,name', 'assignee:id,name'])
                    ->orderBy('due_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Tâche')
                    ->limit(40),
                Tables\Columns\TextColumn::make('project.name')
                    ->label('Projet'),
                Tables\Columns\TextColumn::make('assignee.name')
                    ->label('Assigné à'),
                Tables\Columns\TextColumn::make('due_at')
                    ->label('Échéance')
                    ->dateTime('d/m/Y')
                    ->color(fn ($record) => $record->due_at->isPast() ? 'danger' : null)
                    ->weight(fn ($record) => $record->due_at->isPast() ? 'bold' : null),
            ])
            ->actions([
                Tables\Actions\Action::make('complete')
                    ->label('Terminer')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn ($record) => $record->update(['completed_at' => now()])),
            ])
            ->paginated(false);
    }
}
