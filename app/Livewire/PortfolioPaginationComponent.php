<?php

namespace App\Livewire;

use App\Models\CaseStudy;
use Livewire\Component;

class PortfolioPaginationComponent extends Component
{
    public $initialItemsToShow = 6;
    public $displayCount = 0;
    public $allPortfolios = [];

    public function mount()
    {
        // Portfolio feature now uses CaseStudy model
        $this->allPortfolios = CaseStudy::where('status', 'active')
            ->select(['id', 'title', 'slug', 'description', 'thumbnail', 'industry'])
            ->get()
            ->toArray();
        $this->displayCount = $this->initialItemsToShow;
    }

    public function showMore()
    {
        $this->displayCount += 6;
    }

    public function showLess()
    {
        $this->displayCount = $this->initialItemsToShow;
    }

    public function render()
    {
        $visiblePortfolios = array_slice($this->allPortfolios, 0, $this->displayCount);
        $hasMore = count($this->allPortfolios) > $this->displayCount;

        return view('livewire.portfolio-pagination-component', [
            'visiblePortfolios' => $visiblePortfolios,
            'hasMore' => $hasMore,
            'totalPortfolios' => count($this->allPortfolios),
            'displayingCount' => count($visiblePortfolios),
        ]);
    }
}
