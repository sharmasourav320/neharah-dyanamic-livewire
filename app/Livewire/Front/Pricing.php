<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Pricings;
class Pricing extends Component
{
    public $price;

    public function mount(){
        $this->price=Pricings::where('status',1)->get();
    }
    public function render()
    {
        return view('livewire.front.pricing')
         ->layout('layouts.frontend');
    }
}
