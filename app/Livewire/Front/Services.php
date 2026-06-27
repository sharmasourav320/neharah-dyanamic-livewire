<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Service;
class Services extends Component
{
        
    public $service; 
      public function mount()
    {
         
        $this->service = Service::where('status', 1)
            ->orderBy('sort_order') 
            ->get();
 
       
    }

    public function render()
    {
        return view('livewire.front.services')
         ->layout('layouts.frontend');
    }
}
