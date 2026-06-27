<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Contact;

class EnquiryForm extends Component
{
    public $name;
    public $email;
    public $subject;
    public $message;

    protected $rules = [
        'name' => 'required|min:3|max:100',
        'email' => 'required|email',
        'subject' => 'required|max:255',
        'message' => 'required|min:10',
    ];

    public function submit()
    {
        $this->validate();

        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'type' => 'enquiry'
        ]);

        session()->flash('success', 'Enquiry submitted successfully.');

        $this->reset([
            'name',
            'email',
            'subject',
            'message'
        ]);

        $this->dispatch('close-enquiry-modal');
    }

    public function render()
    {
        return view('livewire.front.enquiry-form');
    }
}