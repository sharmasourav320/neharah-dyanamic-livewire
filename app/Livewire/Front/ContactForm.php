<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\Contact;

class ContactForm extends Component
{
    public $name;
    public $email;
    public $subject;
    public $message;

    public $type = 'enquiry';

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
            'type' => $this->type,
        ]);

        session()->flash(
            'success',
            'Thank you! Your enquiry has been submitted successfully.'
        );

        $this->reset([
            'name',
            'email',
            'subject',
            'message'
        ]);
    }

    public function render()
    {
        return view('livewire.front.contact-form');
    }
}