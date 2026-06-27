<?php

namespace App\Livewire\Admin;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class TeamManager extends Component
{
    use WithPagination;
    use WithFileUploads;

    protected string $paginationTheme = 'tailwind';

    public $teamId;

    public $name;
    public $designation;
    public $image;
    public $description;

    public $facebook;
    public $instagram;
    public $linkedin;

    public $status = true;
    public $sort_order = 0;

    public $search = '';

    public $isEdit = false;

    protected $rules = [
        'name' => 'required',
        'designation' => 'required',
        'status' => 'required',
        'sort_order' => 'required|integer',
    ];

    public function save()
    {
        $this->validate();

        $imagePath = null;

        if ($this->image) {
            $imagePath = $this->image
                ->store('teams', 'public');
        }

        Team::create([
            'name' => $this->name,
            'designation' => $this->designation,
            'image' => $imagePath,
            'description' => $this->description,
            'facebook' => $this->facebook,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ]);

        $this->resetForm();

        session()->flash('success', 'Team Member Added');
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);

        $this->teamId = $team->id;
        $this->name = $team->name;
        $this->designation = $team->designation;
        $this->description = $team->description;

        $this->facebook = $team->facebook;
        $this->instagram = $team->instagram;
        $this->linkedin = $team->linkedin;

        $this->status = $team->status;
        $this->sort_order = $team->sort_order;

        $this->image = $team->image;

        $this->isEdit = true;
    }

    public function update()
    {
        $team = Team::findOrFail($this->teamId);

        $data = [
            'name' => $this->name,
            'designation' => $this->designation,
            'description' => $this->description,
            'facebook' => $this->facebook,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];

        if ($this->image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {

            if ($team->image) {
                Storage::disk('public')->delete($team->image);
            }

            $data['image'] = $this->image
                ->store('teams', 'public');
        }

        $team->update($data);

        $this->resetForm();

        session()->flash('success', 'Updated Successfully');
    }

    public function delete($id)
    {
        $team = Team::findOrFail($id);

        if ($team->image) {
            Storage::disk('public')->delete($team->image);
        }

        $team->delete();

        session()->flash('success', 'Deleted Successfully');
    }

    public function resetForm()
    {
        $this->reset();

        $this->status = true;
        $this->sort_order = 0;
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.team-manager', [
            'teams' => Team::where('name', 'like', '%'.$this->search.'%')
                ->orderBy('sort_order')
                ->paginate(10)
        ])->layout('layouts.app');
    }
}