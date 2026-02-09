<?php

namespace App\Filament\Widgets;

use App\Domain\Dashboard\BuildDashboardData;
use App\Domain\Dashboard\DashboardFilters;
use Filament\Facades\Filament;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CrmStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $tenant = Filament::getTenant();

        if (! $tenant) {
            return [];
        }

        $builder = app(BuildDashboardData::class);
        $filters = new DashboardFilters(workspaceId: $tenant->id);
        $data = $builder->handle(auth()->user(), $filters);

        return [
            Stat::make('Projets actifs', $data->kpis['active_projects'])
                ->description('En cours')
                ->descriptionIcon('heroicon-m-folder', IconPosition::Before)
                ->color('success'),
            Stat::make('Opportunités ouvertes', $data->kpis['open_opportunities'])
                ->description('Dans le pipeline')
                ->descriptionIcon('heroicon-m-currency-euro', IconPosition::Before)
                ->color('info'),
            Stat::make('Valeur du pipeline', number_format($data->kpis['pipeline_value'], 0, ',', ' ') . ' €')
                ->description('Total des opportunités ouvertes')
                ->descriptionIcon('heroicon-m-banknotes', IconPosition::Before)
                ->color('primary'),
            Stat::make('Tâches en retard', $data->kpis['overdue_tasks'])
                ->description($data->kpis['tasks_due_7_days'] . ' à venir (7j)')
                ->descriptionIcon('heroicon-m-exclamation-triangle', IconPosition::Before)
                ->color($data->kpis['overdue_tasks'] > 0 ? 'danger' : 'success'),
        ];
    }
}
