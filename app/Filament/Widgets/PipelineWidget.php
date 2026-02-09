<?php

namespace App\Filament\Widgets;

use App\Domain\Dashboard\BuildDashboardData;
use App\Domain\Dashboard\DashboardFilters;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PipelineWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected function getHeading(): ?string
    {
        return 'Performance commerciale';
    }

    protected function getStats(): array
    {
        $tenant = Filament::getTenant();

        if (! $tenant) {
            return [];
        }

        $builder = app(BuildDashboardData::class);
        $data = $builder->handle(auth()->user(), new DashboardFilters(workspaceId: $tenant->id));

        return [
            Stat::make('Opportunités gagnées', $data->performance['won_opportunities'])
                ->color('success'),
            Stat::make('Opportunités perdues', $data->performance['lost_opportunities'])
                ->color('danger'),
            Stat::make('Taux de conversion', $data->performance['conversion_rate'] . '%')
                ->color($data->performance['conversion_rate'] >= 50 ? 'success' : 'warning'),
            Stat::make('Tâches terminées', $data->performance['tasks_completed_in_period'])
                ->description('Sur les 30 derniers jours')
                ->color('info'),
        ];
    }
}
