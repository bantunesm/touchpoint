<?php

namespace App\Domain\Dashboard;

use App\Domain\Workspaces\ResolveWorkspace;
use App\Models\Activity;
use App\Models\Opportunity;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Carbon;

class BuildDashboardData
{
    public function __construct(private readonly ResolveWorkspace $resolveWorkspace)
    {
    }

    public function handle(User $user, DashboardFilters $filters): DashboardData
    {
        $workspace = $this->resolveWorkspace->forUser($user, $filters->workspaceId);

        if (! $workspace) {
            return DashboardData::empty($filters->workspaceId);
        }

        $periodStart = now()->subDays($filters->periodDays)->startOfDay();
        $periodEnd = now()->endOfDay();

        $projectIds = Project::query()
            ->forWorkspace($workspace->id)
            ->when($filters->projectId, fn ($query) => $query->whereKey($filters->projectId))
            ->pluck('id');

        if ($projectIds->isEmpty()) {
            return DashboardData::empty($workspace->id);
        }

        $projectScope = Project::query()->whereIn('id', $projectIds);
        $opportunityScope = Opportunity::query()->forWorkspace($workspace->id)->whereIn('project_id', $projectIds);
        $activityScope = Activity::query()->forWorkspace($workspace->id)->whereIn('project_id', $projectIds);

        $kpis = [
            'active_projects' => (clone $projectScope)->where('status', 'active')->count(),
            'open_opportunities' => (clone $opportunityScope)->open()->count(),
            'pipeline_value' => (float) ((clone $opportunityScope)->open()->sum('amount') ?? 0),
            'activities_in_period' => (clone $activityScope)->whereBetween('created_at', [$periodStart, $periodEnd])->count(),
            'overdue_tasks' => (clone $activityScope)->tasks()->pending()->whereNotNull('due_at')->where('due_at', '<', now())->count(),
            'tasks_due_7_days' => (clone $activityScope)->tasks()->pending()->whereBetween('due_at', [now(), now()->copy()->addDays(7)])->count(),
        ];

        $projectOverview = Project::query()
            ->whereIn('id', $projectIds)
            ->withCount([
                'contacts',
                'opportunities as open_opportunities_count' => fn ($query) => $query->where('status', 'open'),
                'activities as recent_activities_count' => fn ($query) => $query->whereBetween('created_at', [$periodStart, $periodEnd]),
            ])
            ->withMin([
                'activities as next_task_due_at' => fn ($query) => $query
                    ->where('type', 'task')
                    ->whereNull('completed_at')
                    ->whereNotNull('due_at'),
            ], 'due_at')
            ->orderByDesc('last_activity_at')
            ->limit(20)
            ->get()
            ->map(fn (Project $project) => [
                'id' => $project->id,
                'name' => $project->name,
                'status' => $project->status,
                'progress_percent' => $project->progress_percent,
                'last_activity_at' => optional($project->last_activity_at)?->toIso8601String(),
                'contacts_count' => $project->contacts_count,
                'open_opportunities_count' => $project->open_opportunities_count,
                'recent_activities_count' => $project->recent_activities_count,
                'next_task_due_at' => $this->normalizeDate($project->next_task_due_at),
            ])
            ->values()
            ->all();

        $recentActivity = Activity::query()
            ->whereIn('project_id', $projectIds)
            ->with(['project:id,name', 'author:id,name', 'assignee:id,name'])
            ->when($filters->assigneeId, fn ($query) => $query->where('assigned_to', $filters->assigneeId))
            ->latest('created_at')
            ->limit(20)
            ->get()
            ->map(fn (Activity $activity) => [
                'id' => $activity->id,
                'type' => $activity->type,
                'title' => $activity->title,
                'project' => $activity->project?->name,
                'author' => $activity->author?->name,
                'assignee' => $activity->assignee?->name,
                'created_at' => $activity->created_at->toIso8601String(),
                'due_at' => optional($activity->due_at)?->toIso8601String(),
                'completed_at' => optional($activity->completed_at)?->toIso8601String(),
            ])
            ->all();

        $upcomingTasks = Activity::query()
            ->whereIn('project_id', $projectIds)
            ->tasks()
            ->pending()
            ->whereNotNull('due_at')
            ->when($filters->assigneeId, fn ($query) => $query->where('assigned_to', $filters->assigneeId))
            ->whereBetween('due_at', [now()->startOfDay(), now()->copy()->addDays(14)->endOfDay()])
            ->with(['project:id,name', 'assignee:id,name'])
            ->orderBy('due_at')
            ->limit(20)
            ->get()
            ->map(fn (Activity $task) => [
                'id' => $task->id,
                'title' => $task->title,
                'project' => $task->project?->name,
                'assignee' => $task->assignee?->name,
                'due_at' => optional($task->due_at)?->toIso8601String(),
            ])
            ->all();

        $wonCount = (clone $opportunityScope)
            ->where('status', 'won')
            ->whereBetween('closed_at', [$periodStart, $periodEnd])
            ->count();

        $lostCount = (clone $opportunityScope)
            ->where('status', 'lost')
            ->whereBetween('closed_at', [$periodStart, $periodEnd])
            ->count();

        $closedTotal = $wonCount + $lostCount;

        $performance = [
            'won_opportunities' => $wonCount,
            'lost_opportunities' => $lostCount,
            'conversion_rate' => $closedTotal > 0 ? round(($wonCount / $closedTotal) * 100, 1) : 0,
            'tasks_completed_in_period' => (clone $activityScope)
                ->tasks()
                ->whereBetween('completed_at', [$periodStart, $periodEnd])
                ->count(),
        ];

        return new DashboardData(
            workspaceId: $workspace->id,
            generatedAt: now()->toIso8601String(),
            kpis: $kpis,
            projectOverview: $projectOverview,
            recentActivity: $recentActivity,
            upcomingTasks: $upcomingTasks,
            performance: $performance,
        );
    }

    private function normalizeDate(mixed $date): ?string
    {
        if ($date instanceof Carbon) {
            return $date->toIso8601String();
        }

        if (is_string($date)) {
            return Carbon::parse($date)->toIso8601String();
        }

        return null;
    }
}
