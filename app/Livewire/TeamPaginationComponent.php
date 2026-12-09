<?php

namespace App\Livewire;

use App\Models\Team;
use Livewire\Component;

class TeamPaginationComponent extends Component
{
    public $teamTitle = 'Our Team';
    public $initialItemsToShow = 4;
    public $displayCount = 0;
    public $allMembers = [];

    public function mount()
    {
        $this->allMembers = Team::all()->toArray();
        $this->displayCount = $this->initialItemsToShow;
    }

    public function showMore()
    {
        $this->displayCount += 4;
    }

    public function showLess()
    {
        $this->displayCount = $this->initialItemsToShow;
    }

    public function render()
    {
        $visibleMembers = array_slice($this->allMembers, 0, $this->displayCount);
        $hasMore = count($this->allMembers) > $this->displayCount;

        return view('livewire.team-pagination-component', [
            'visibleMembers' => $visibleMembers,
            'hasMore' => $hasMore,
            'totalMembers' => count($this->allMembers),
            'displayingCount' => count($visibleMembers),
        ]);
    }
}
