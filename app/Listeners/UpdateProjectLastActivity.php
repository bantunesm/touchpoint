<?php

namespace App\Listeners;

use App\Events\ActivityLogged;

class UpdateProjectLastActivity
{
    public function handle(ActivityLogged $event): void
    {
        $event->activity->project()->update([
            'last_activity_at' => $event->activity->created_at,
        ]);
    }
}
