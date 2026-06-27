<?php

namespace App\Livewire\Front;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\CareerApplication;

class CareerApply extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $phone;
    public $position;

    public $resume;

    protected $rules = [

        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'position' => 'required',

        'resume' => 'required|mimes:pdf,doc,docx|max:2048'

    ];

    public function submitApplication()
    {
        $this->validate();

        $resumePath = $this->resume
            ->store('career-resume', 'public');

        CareerApplication::create([

            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'position' => $this->position,
            'resume' => $resumePath,

        ]);

        session()->flash(
            'success',
            'Application Submitted Successfully'
        );

        $this->reset();
    }

    public function render()
    {
        return view('livewire.front.career-apply');
    }
}