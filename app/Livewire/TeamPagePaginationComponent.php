<?php

namespace App\Livewire;

use App\Models\Team;
use Livewire\Component;

class TeamPagePaginationComponent extends Component
{
    public $initialItemsToShow = 8;
    public $displayCount = 0;
    public $allTeamMembers = [];

    public function mount()
    {
        $this->allTeamMembers = Team::all()->toArray();
        $this->displayCount = $this->initialItemsToShow;
    }

    public function showMore()
    {
        $this->displayCount += 8;
    }

    public function showLess()
    {
        $this->displayCount = $this->initialItemsToShow;
    }

    public function render()
    {
        $visibleMembers = array_slice($this->allTeamMembers, 0, $this->displayCount);
        $hasMore = count($this->allTeamMembers) > $this->displayCount;

        return view('livewire.team-page-pagination-component', [
            'visibleMembers' => $visibleMembers,
            'hasMore' => $hasMore,
            'totalMembers' => count($this->allTeamMembers),
            'displayingCount' => count($visibleMembers),
        ]);
    }
}
