<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProjectResource;
use App\Models\Project;
use Filament\Facades\Filament;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ProjectOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Projets actifs';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Project::query()
                    ->where('workspace_id', Filament::getTenant()?->id)
                    ->where('status', 'active')
                    ->withCount(['contacts', 'opportunities'])
                    ->orderByDesc('last_activity_at')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Projet')
                    ->url(fn ($record) => ProjectResource::getUrl('edit', ['record' => $record])),
                Tables\Columns\TextColumn::make('progress_percent')
                    ->label('Progression')
                    ->suffix('%'),
                Tables\Columns\TextColumn::make('contacts_count')
                    ->label('Contacts'),
                Tables\Columns\TextColumn::make('opportunities_count')
                    ->label('Opportunités'),
                Tables\Columns\TextColumn::make('last_activity_at')
                    ->label('Dernière activité')
                    ->since(),
            ])
            ->paginated(false);
    }
}
