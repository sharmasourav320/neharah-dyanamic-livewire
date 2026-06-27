<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\AboutPage;
use App\Models\Company;
 
use App\Models\Team;
class About extends Component
{
   public $about;
   public $company;
    public $team;
   public function mount(){
     $this->about =AboutPage::where('id',1)
            ->firstOrFail();
             $this->company = Company::orderBy('sort_order')->get();

        
        $this->team = Team::orderBy('sort_order')->get();
   }
    public function render()
    {
        return view('livewire.front.about')
        ->layout('layouts.frontend');
    }
}
