<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ServiceManager extends Component
{
    use WithPagination, WithFileUploads;

    public $title;
    public $slug;
    public $image;

    public $short_description;
    public $description;

    public $status = true;
    public $sort_order = 0;

    public $serviceId;

    public $search = '';

    public $isEdit = false;

    protected $rules = [

        'title' => 'required|min:3',

        'slug' => 'required',

        'image' => 'nullable|image|max:2048',

        'short_description' => 'nullable',

        'description' => 'nullable',

        'status' => 'required',

        'sort_order' => 'required|integer',
    ];

    public function updatedTitle()
    {
        if(!$this->isEdit){

            $this->slug = \Str::slug(
                $this->title
            );
        }
    }

    public function save()
    {
        $this->validate();

        $imagePath = null;

        if(
            $this->image
            instanceof
            TemporaryUploadedFile
        ){
            $imagePath =
                $this->image
                    ->store(
                        'services',
                        'public'
                    );
        }

        Service::create([

            'title' => $this->title,

            'slug' => $this->slug,

            'image' => $imagePath,

            'short_description' =>
                $this->short_description,

            'description' =>
                $this->description,

            'status' =>
                $this->status,

            'sort_order' =>
                $this->sort_order,
        ]);

        $this->resetForm();

        session()->flash(
            'success',
            'Service Added Successfully'
        );
    }

    public function edit($id)
    {
        $service =
            Service::findOrFail($id);

        $this->serviceId =
            $service->id;

        $this->title =
            $service->title;

        $this->slug =
            $service->slug;

        $this->image =
            $service->image;

        $this->short_description =
            $service->short_description;

        $this->description =
            $service->description;

        $this->status =
            $service->status;

        $this->sort_order =
            $service->sort_order;

        $this->isEdit = true;

        $this->dispatch(
            'editor-content',
            content:
            $service->description
        );
    }

    public function update()
    {
        $this->validate();

        $service =
            Service::findOrFail(
                $this->serviceId
            );

        $data = [

            'title' =>
                $this->title,

            'slug' =>
                $this->slug,

            'short_description' =>
                $this->short_description,

            'description' =>
                $this->description,

            'status' =>
                $this->status,

            'sort_order' =>
                $this->sort_order,
        ];

        if(
            $this->image
            instanceof
            TemporaryUploadedFile
        ){

            if(
                $service->image &&
                Storage::disk('public')
                    ->exists(
                        $service->image
                    )
            ){
                Storage::disk('public')
                    ->delete(
                        $service->image
                    );
            }

            $data['image'] =
                $this->image
                    ->store(
                        'services',
                        'public'
                    );
        }

        $service->update($data);

        session()->flash(
            'success',
            'Service Updated'
        );

        $this->resetForm();
    }

    public function delete($id)
    {
        $service =
            Service::findOrFail($id);

        if(
            $service->image &&
            Storage::disk('public')
                ->exists(
                    $service->image
                )
        ){
            Storage::disk('public')
                ->delete(
                    $service->image
                );
        }

        $service->delete();

        session()->flash(
            'success',
            'Deleted Successfully'
        );
    }

    public function resetForm()
    {
        $this->reset();

        $this->status = true;

        $this->sort_order = 0;

        $this->isEdit = false;

        $this->dispatch(
            'editor-content',
            content: ''
        );
    }

    public function render()
    {
        return view(
            'livewire.admin.service-manager',
            [

                'services' =>

                Service::where(
                    'title',
                    'like',
                    '%'.$this->search.'%'
                )

                ->orderBy(
                    'sort_order'
                )

                ->paginate(10)

            ]
        )->layout('layouts.app');
    }
}