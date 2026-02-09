<?php

namespace App\Domain\Workspaces;

use App\Models\User;
use App\Models\Workspace;

class ResolveWorkspace
{
    public function forUser(User $user, ?int $workspaceId = null): ?Workspace
    {
        if ($workspaceId !== null) {
            return Workspace::query()
                ->whereKey($workspaceId)
                ->where(function ($query) use ($user) {
                    $query->where('owner_id', $user->id)
                        ->orWhereHas('users', fn ($userQuery) => $userQuery->where('users.id', $user->id));
                })
                ->first();
        }

        return Workspace::query()
            ->where('owner_id', $user->id)
            ->orWhereHas('users', fn ($query) => $query->where('users.id', $user->id))
            ->orderBy('id')
            ->first();
    }
}
