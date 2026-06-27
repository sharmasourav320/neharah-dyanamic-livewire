<?php

namespace App\Livewire\Admin;

use App\Models\Testimonial;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class TestimonialManager extends Component
{
    use WithPagination, WithFileUploads;

    protected string $paginationTheme = 'tailwind';

    public $name;
    public $designation;
    public $company;
    public $image;
    public $description;
    public $rating = 5;
    public $status = true;
    public $sort_order = 0;

    public $testimonialId;
    public $isEdit = false;
    public $search = '';

    protected $rules = [

        'name' => 'required|min:2',
        'designation' => 'nullable',
        'company' => 'nullable',
        'description' => 'required',
        'rating' => 'required|integer|min:1|max:5',
        'image' => 'nullable|image|max:2048',
        'sort_order' => 'required|integer',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate();

        $imagePath = null;

        if ($this->image instanceof TemporaryUploadedFile) {

            $imagePath = $this->image
                ->store('testimonials', 'public');
        }

        Testimonial::create([

            'name' => $this->name,
            'designation' => $this->designation,
            'company' => $this->company,
            'image' => $imagePath,
            'description' => $this->description,
            'rating' => $this->rating,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ]);

        $this->resetForm();

        session()->flash(
            'success',
            'Testimonial Added Successfully'
        );
    }

    public function edit($id)
    {
        $testimonial =
            Testimonial::findOrFail($id);

        $this->testimonialId =
            $testimonial->id;

        $this->name =
            $testimonial->name;

        $this->designation =
            $testimonial->designation;

        $this->company =
            $testimonial->company;

        $this->image =
            $testimonial->image;

        $this->description =
            $testimonial->description;

        $this->rating =
            $testimonial->rating;

        $this->status =
            $testimonial->status;

        $this->sort_order =
            $testimonial->sort_order;

        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $testimonial =
            Testimonial::findOrFail(
                $this->testimonialId
            );

        $data = [

            'name' => $this->name,
            'designation' => $this->designation,
            'company' => $this->company,
            'description' => $this->description,
            'rating' => $this->rating,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];

        if ($this->image instanceof TemporaryUploadedFile) {

            if ($testimonial->image &&
                Storage::disk('public')->exists(
                    $testimonial->image
                )) {

                Storage::disk('public')->delete(
                    $testimonial->image
                );
            }

            $data['image'] =
                $this->image->store(
                    'testimonials',
                    'public'
                );
        }

        $testimonial->update($data);

        $this->resetForm();

        session()->flash(
            'success',
            'Updated Successfully'
        );
    }

    public function delete($id)
    {
        $testimonial =
            Testimonial::findOrFail($id);

        if ($testimonial->image &&
            Storage::disk('public')->exists(
                $testimonial->image
            )) {

            Storage::disk('public')->delete(
                $testimonial->image
            );
        }

        $testimonial->delete();

        session()->flash(
            'success',
            'Deleted Successfully'
        );
    }

    public function resetForm()
    {
        $this->reset();

        $this->status = true;
        $this->rating = 5;
        $this->sort_order = 0;
        $this->isEdit = false;
    }

    public function render()
    {
        return view(
            'livewire.admin.testimonial-manager',
            [

                'testimonials' =>

                Testimonial::where(
                    'name',
                    'like',
                    '%'.$this->search.'%'
                )

                ->orderBy('sort_order')

                ->paginate(10)

            ]
        )->layout('layouts.app');
    }
}