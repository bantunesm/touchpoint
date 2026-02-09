<?php

namespace App\Filament\Resources\OpportunityResource\Pages;

use App\Filament\Resources\OpportunityResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListOpportunities extends ListRecords
{
    protected static string $resource = OpportunityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Toutes')
                ->icon('heroicon-o-rectangle-stack'),
            'lead' => Tab::make('Leads')
                ->icon('heroicon-o-funnel')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 'lead'))
                ->badge(fn () => $this->getStageCount('lead')),
            'qualified' => Tab::make('Qualifiés')
                ->icon('heroicon-o-check-badge')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 'qualified'))
                ->badge(fn () => $this->getStageCount('qualified')),
            'proposal' => Tab::make('Propositions')
                ->icon('heroicon-o-document-text')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 'proposal'))
                ->badge(fn () => $this->getStageCount('proposal')),
            'negotiation' => Tab::make('Négociation')
                ->icon('heroicon-o-scale')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 'negotiation'))
                ->badge(fn () => $this->getStageCount('negotiation')),
            'won' => Tab::make('Gagnés')
                ->icon('heroicon-o-trophy')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 'won'))
                ->badge(fn () => $this->getStageCount('won'))
                ->badgeColor('success'),
            'lost' => Tab::make('Perdus')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 'lost'))
                ->badge(fn () => $this->getStageCount('lost'))
                ->badgeColor('danger'),
        ];
    }

    protected function getStageCount(string $stage): int
    {
        return $this->getModel()::query()
            ->where('stage', $stage)
            ->count();
    }
}
