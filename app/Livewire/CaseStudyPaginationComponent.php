<?php

namespace App\Livewire;

use App\Models\CaseStudy;
use Livewire\Component;

class CaseStudyPaginationComponent extends Component
{
    public $initialItemsToShow = 6;
    public $displayCount = 0;
    public $allCaseStudies = [];
    public $industryFilter = null;
    public $searchQuery = '';

    public function mount($industryFilter = null, $searchQuery = '')
    {
        $this->industryFilter = $industryFilter;
        $this->searchQuery = $searchQuery;
        $this->loadCaseStudies();
        $this->displayCount = $this->initialItemsToShow;
    }

    public function loadCaseStudies()
    {
        $query = CaseStudy::query();
        
        if ($this->industryFilter) {
            $query->where('industry', $this->industryFilter);
        }
        
        if ($this->searchQuery) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->searchQuery . '%')
                  ->orWhere('description', 'like', '%' . $this->searchQuery . '%');
            });
        }
        
        $this->allCaseStudies = $query->get()->toArray();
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
        $visibleCaseStudies = array_slice($this->allCaseStudies, 0, $this->displayCount);
        $hasMore = count($this->allCaseStudies) > $this->displayCount;

        return view('livewire.case-study-pagination-component', [
            'visibleCaseStudies' => $visibleCaseStudies,
            'hasMore' => $hasMore,
            'totalCaseStudies' => count($this->allCaseStudies),
            'displayingCount' => count($visibleCaseStudies),
        ]);
    }
}
