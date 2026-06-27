<?php

namespace App\Livewire\Admin;

use App\Models\Career;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class CareerManager extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public $careerId;

    public $title;
    public $slug;

    public $experience;
    public $location;

    public $vacancy = 1;

    public $description;

    public $status = true;

    public $sort_order = 0;

    public $search = '';

    public $isEdit = false;

    protected $rules = [

        'title' => 'required',
        'experience' => 'required',
        'location' => 'required',

    ];

    public function updatedTitle()
    {
        if (!$this->isEdit) {

            $this->slug = Str::slug($this->title);

        }
    }

    public function save()
    {
        $this->validate();

        Career::create([

            'title' => $this->title,
            'slug' => $this->slug,
            'experience' => $this->experience,
            'location' => $this->location,
            'vacancy' => $this->vacancy,
            'description' => $this->description,
            'status' => $this->status,
            'sort_order' => $this->sort_order,

        ]);

        $this->resetForm();

        session()->flash('success', 'Career Added Successfully');
    }

    public function edit($id)
    {
        $career = Career::findOrFail($id);

        $this->careerId = $career->id;

        $this->title = $career->title;
        $this->slug = $career->slug;

        $this->experience = $career->experience;
        $this->location = $career->location;

        $this->vacancy = $career->vacancy;

        $this->description = $career->description;

        $this->status = $career->status;

        $this->sort_order = $career->sort_order;

        $this->isEdit = true;
    }

    public function update()
    {
        $career = Career::findOrFail($this->careerId);

        $career->update([

            'title' => $this->title,
            'slug' => $this->slug,
            'experience' => $this->experience,
            'location' => $this->location,
            'vacancy' => $this->vacancy,
            'description' => $this->description,
            'status' => $this->status,
            'sort_order' => $this->sort_order,

        ]);

        $this->resetForm();

        session()->flash('success', 'Career Updated Successfully');
    }

    public function delete($id)
    {
        Career::findOrFail($id)->delete();

        session()->flash('success', 'Career Deleted Successfully');
    }

    public function resetForm()
    {
        $this->reset();

        $this->status = true;
        $this->vacancy = 1;
        $this->sort_order = 0;
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.career-manager', [

            'careers' => Career::query()

                ->where(function ($query) {

                    $query->where('title', 'like', "%{$this->search}%")
                          ->orWhere('location', 'like', "%{$this->search}%");

                })

                ->orderBy('sort_order')
                ->paginate(10)

        ])->layout('layouts.app');
    }
}