<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Career as Careers;
use App\Models\CareerApplication;
use Livewire\WithFileUploads;
class Career extends Component
{
    use WithFileUploads;
    public $jobsdetail;


    public $name;
    public $email;
    public $phone;
    public $position;
    public $resume;
  public function submitApplication()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'position' => 'required',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $resumePath = $this->resume->store('career-resume', 'public');

        CareerApplication::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'position' => $this->position,
            'resume' => $resumePath,
        ]);

        session()->flash('success', 'Application Submitted Successfully');

        $this->reset();
    }

     public function mount()
    {
         $this->jobsdetail = Careers::where('status',1)->orderby('sort_order','asc')->get();
    }
    public function render()
    {
        return view('livewire.front.career')
         ->layout('layouts.frontend');
    }
}
