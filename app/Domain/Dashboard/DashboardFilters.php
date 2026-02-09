<?php

namespace App\Domain\Dashboard;

class DashboardFilters
{
    public function __construct(
        public readonly ?int $workspaceId = null,
        public readonly ?int $projectId = null,
        public readonly ?int $assigneeId = null,
        public readonly int $periodDays = 30,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $periodDays = (int) ($data['period_days'] ?? 30);
        $periodDays = max(7, min($periodDays, 365));

        return new self(
            workspaceId: isset($data['workspace_id']) ? (int) $data['workspace_id'] : null,
            projectId: isset($data['project_id']) ? (int) $data['project_id'] : null,
            assigneeId: isset($data['assignee_id']) ? (int) $data['assignee_id'] : null,
            periodDays: $periodDays,
        );
    }
}
