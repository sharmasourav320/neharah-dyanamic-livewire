<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Blogs;
use DB;
class Blog extends Component
{
    public $blog;
    public $categories;
    public function mount(){
        $this->blog = Blogs::where('status', 1)
            ->orderBy('sort_order') 
            ->get();

       $this->categories = Blogs::where('status', 1)
        ->select(
        'category',
        DB::raw('COUNT(*) as total'),
        DB::raw('MIN(slug) as slug')
    )
        ->groupBy('category')
        ->orderBy('category')
        ->get();
    }
public function render()
    {
        return view('livewire.front.blog')
         ->layout('layouts.frontend');
    }
}
