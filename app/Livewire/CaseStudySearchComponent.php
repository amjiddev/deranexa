<?php

namespace App\Livewire;

use App\Models\CaseStudy;
use Livewire\Component;

class CaseStudySearchComponent extends Component
{
    public $search = '';
    public $industry = '';

    public function clearSearch()
    {
        $this->search = '';
    }

    public function render()
    {
        $query = CaseStudy::query();

        // Search by title or description
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by industry
        if ($this->industry) {
            $query->where('industry', $this->industry);
        }

        $caseStudies = $query->paginate(9);

        return view('livewire.case-study-search-component', [
            'caseStudies' => $caseStudies,
        ]);
    }
}
