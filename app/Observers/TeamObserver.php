<?php

namespace App\Observers;

use App\Models\Team;
use App\Services\CacheService;

class TeamObserver
{
    /**
     * Handle the Team "created" event.
     */
    public function created(Team $team): void
    {
        $this->clearTeamCaches();
    }

    /**
     * Handle the Team "updated" event.
     */
    public function updated(Team $team): void
    {
        $this->clearTeamCaches();
    }

    /**
     * Handle the Team "deleted" event.
     */
    public function deleted(Team $team): void
    {
        $this->clearTeamCaches();
    }

    /**
     * Handle the Team "restored" event.
     */
    public function restored(Team $team): void
    {
        $this->clearTeamCaches();
    }

    /**
     * Handle the Team "force deleted" event.
     */
    public function forceDeleted(Team $team): void
    {
        $this->clearTeamCaches();
    }

    /**
     * Clear team-related caches
     */
    private function clearTeamCaches(): void
    {
        CacheService::forget('team_members');
    }
}