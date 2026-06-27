<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\History;

class HistoryManager extends Component
{
    use WithPagination;

    public $historyId;

    public $year;
    public $description;

    public $sort_order = 0;
    public $status = true;

    public $search = '';

    public $isEdit = false;

    protected $rules = [

        'year' => 'required',
        'description' => 'required',

    ];

    public function save()
    {
        $this->validate();

        History::create([

            'year' => $this->year,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'status' => $this->status,

        ]);

        $this->resetForm();

        session()->flash(
            'success',
            'History Added Successfully'
        );
    }

    public function edit($id)
    {
        $history = History::findOrFail($id);

        $this->historyId = $history->id;

        $this->year = $history->year;
        $this->description = $history->description;

        $this->sort_order = $history->sort_order;
        $this->status = $history->status;

        $this->isEdit = true;
    }

    public function update()
    {
        $history = History::findOrFail($this->historyId);

        $history->update([

            'year' => $this->year,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'status' => $this->status,

        ]);

        $this->resetForm();

        session()->flash(
            'success',
            'History Updated Successfully'
        );
    }

    public function delete($id)
    {
        History::findOrFail($id)->delete();

        session()->flash(
            'success',
            'History Deleted Successfully'
        );
    }

    public function resetForm()
    {
        $this->reset();

        $this->sort_order = 0;
        $this->status = true;
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.history-manager', [

            'histories' => History::query()

                ->where('year', 'like', "%{$this->search}%")

                ->orWhere('description', 'like', "%{$this->search}%")

                ->orderBy('sort_order')

                ->paginate(10)

        ])->layout('layouts.app');
    }
}