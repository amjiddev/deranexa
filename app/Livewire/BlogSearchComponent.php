<?php

namespace App\Livewire;

use App\Models\Blog;
use App\Models\Category;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BlogSearchComponent extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $category = null;

    public int $perPage = 12;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Blog::published();

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by category
        if ($this->category) {
            $query->byCategory($this->category);
        }

        // Default sort: Latest first
        $query->orderBy('created_at', 'desc');

        $blogs = $query->get();
        $categories = Category::where('type', 'blog')->orderBy('name', 'asc')->get();

        return view('livewire.blog-search-component', [
            'blogs' => $blogs,
            'categories' => $categories,
        ]);
    }
}
