<?php

namespace App\Livewire;

use Livewire\Component;

class OtherBlogsComponent extends Component
{
    public $blogs = [];
    public $totalBlogs = 0;
    public $displayCount = 2;
    public $incrementBy = 2;

    public function mount($blogs)
    {
        $this->blogs = $blogs->toArray();
        $this->totalBlogs = count($this->blogs);
    }

    public function showMore()
    {
        $this->displayCount += $this->incrementBy;
    }

    public function showLess()
    {
        $this->displayCount = $this->incrementBy;
    }

    public function render()
    {
        $displayedBlogs = array_slice($this->blogs, 0, $this->displayCount);
        $remainingBlogs = $this->totalBlogs - $this->displayCount;

        return view('livewire.other-blogs-component', [
            'displayedBlogs' => $displayedBlogs,
            'remainingBlogs' => $remainingBlogs,
            'showMore' => $this->displayCount < $this->totalBlogs,
            'showLess' => $this->displayCount > $this->incrementBy,
        ]);
    }
}
