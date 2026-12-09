<?php

namespace App\Livewire;

use App\Models\CaseStudy;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PortfolioFilterComponent extends Component
{
    use WithPagination;

    #[Url]
    public ?string $industry = null;

    #[Url]
    public string $sort = 'latest';

    #[Url]
    public string $search = '';

    public int $perPage = 9;

    public function updatedIndustry()
    {
        $this->resetPage();
    }

    public function updatedSort()
    {
        $this->resetPage();
        $this->dispatch('reset-pagination');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = CaseStudy::query()
            ->where('status', 'active');

        // Filter by industry
        if ($this->industry) {
            $query->where('industry', $this->industry);
        }

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhere('industry', 'like', '%' . $this->search . '%');
            });
        }

        // Sort - Apply sorting based on selected option
        switch ($this->sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'featured':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                // Latest first (default)
                $query->orderBy('created_at', 'desc');
                break;
        }

        $items = $query->paginate($this->perPage);

        // Get unique industries for filtering
        $industries = CaseStudy::active()
            ->distinct()
            ->pluck('industry')
            ->filter()
            ->values();

        return view('livewire.portfolio-filter-component', [
            'items' => $items,
            'industries' => $industries,
        ]);
    }
}
