<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Service;
class ServiceDetails extends Component
{
       public $serviceDetail;
       public $service;


    public function mount($slug)
    {
         
        $this->serviceDetail = Service::with('faqs')->where('slug',$slug)
        ->where('status', 1)
        ->orderBy('sort_order') 
        ->firstOrFail();
        $this->service = Service::where('status', 1)
            ->orderBy('sort_order') 
            ->get();
 
       
    }
    public function render()
    {
        return view('livewire.front.service-details')
         ->layout('layouts.frontend');
    }
}
