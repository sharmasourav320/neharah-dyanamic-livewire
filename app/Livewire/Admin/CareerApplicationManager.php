<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\CareerApplication;

class CareerApplicationManager extends Component
{
    use WithPagination;

    public $search='';

    public function delete($id)
    {
        CareerApplication::findOrFail($id)
            ->delete();

        session()->flash(
            'success',
            'Application Deleted'
        );
    }

    public function render()
    {
        return view(
            'livewire.admin.career-application-manager',
            [

                'applications' => CareerApplication::where(
                        'name',
                        'like',
                        "%{$this->search}%"
                    )
                    ->latest()
                    ->paginate(10)

            ]
        )->layout('layouts.app');
    }
}