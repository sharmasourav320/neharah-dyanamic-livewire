<?php

namespace App\Livewire\Admin\Contacts;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Contact;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';

    public function render()
    {
        return view('livewire.admin.contacts.index', [

            'contacts' => Contact::query()

                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('name', 'like', "%{$this->search}%")
                          ->orWhere('email', 'like', "%{$this->search}%")
                          
                          ->orWhere('subject', 'like', "%{$this->search}%");
                    });
                })

                ->when($this->status !== '', function ($query) {
                    $query->where('is_read', $this->status);
                })

                ->latest()
                ->paginate(10)

        ])->layout('layouts.app');
    }
}