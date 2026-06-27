<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\HomePage;
use App\Models\Company;
use App\Models\Service;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Blog;
use App\Models\History;
class Home extends Component
{
    public $home;
    public $company;
    public $service;
    public $team;
    public $testimonial;
    public $blog;
      public function mount()
    {
        $this->home = HomePage::find(1);

        $this->company = Company::orderBy('sort_order')->get();

        $this->service = Service::where('status', 1)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $this->team = Team::orderBy('sort_order')->get();

        $this->testimonial = Testimonial::orderBy('sort_order')->get();

        $this->blog = Blog::where('status', 1)
            ->orderBy('sort_order')
            ->take(3)
            ->get();
          
            $this->histories= History::orderby('sort_order','asc')->get();
    }

    public function render()
    {   return view('livewire.front.home')
        ->layout('layouts.frontend');
    }
}
