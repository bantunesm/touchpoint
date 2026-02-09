<?php

namespace App\Domain\Dashboard;

class DashboardData
{
    /**
     * @param  array<string, mixed>  $kpis
     * @param  array<int, array<string, mixed>>  $projectOverview
     * @param  array<int, array<string, mixed>>  $recentActivity
     * @param  array<int, array<string, mixed>>  $upcomingTasks
     * @param  array<string, mixed>  $performance
     */
    public function __construct(
        public readonly ?int $workspaceId,
        public readonly string $generatedAt,
        public readonly array $kpis,
        public readonly array $projectOverview,
        public readonly array $recentActivity,
        public readonly array $upcomingTasks,
        public readonly array $performance,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'workspace_id' => $this->workspaceId,
            'generated_at' => $this->generatedAt,
            'kpis' => $this->kpis,
            'project_overview' => $this->projectOverview,
            'recent_activity' => $this->recentActivity,
            'upcoming_tasks' => $this->upcomingTasks,
            'performance' => $this->performance,
        ];
    }

    public static function empty(?int $workspaceId = null): self
    {
        return new self(
            workspaceId: $workspaceId,
            generatedAt: now()->toIso8601String(),
            kpis: [
                'active_projects' => 0,
                'open_opportunities' => 0,
                'pipeline_value' => 0,
                'activities_in_period' => 0,
                'overdue_tasks' => 0,
                'tasks_due_7_days' => 0,
            ],
            projectOverview: [],
            recentActivity: [],
            upcomingTasks: [],
            performance: [
                'won_opportunities' => 0,
                'lost_opportunities' => 0,
                'conversion_rate' => 0,
                'tasks_completed_in_period' => 0,
            ],
        );
    }
}
