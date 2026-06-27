<?php

namespace App\Livewire\Admin\Pages;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\AboutPage as AboutPageModel;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AboutPage extends Component
{
    use WithFileUploads;

    public $heading;
    public $description;

    public $image_one;
    public $image_two;
    public $image_three;

    public $button_text;
    public $button_link;

    public $why_choose_heading;
    public $why_choose_description;
    public $why_choose_image;

    public $conversion_rate;
    public $saved_per_month;
    public $projects_completed;
    public $satisfied_customers;
    public $revenue;

    public $aboutPage;

    public function mount()
    {
        $this->aboutPage = AboutPageModel::first();

        if ($this->aboutPage) {

            $this->fill(
                $this->aboutPage->toArray()
            );
        }
    }

    public function save()
    {
        $data = [

            'heading' => $this->heading,
            'description' => $this->description,

            'button_text' => $this->button_text,
            'button_link' => $this->button_link,

            'why_choose_heading' =>
                $this->why_choose_heading,

            'why_choose_description' =>
                $this->why_choose_description,

            'conversion_rate' =>
                $this->conversion_rate,

            'saved_per_month' =>
                $this->saved_per_month,

            'projects_completed' =>
                $this->projects_completed,

            'satisfied_customers' =>
                $this->satisfied_customers,

            'revenue' =>
                $this->revenue,
        ];

        if (
            $this->image_one
            instanceof TemporaryUploadedFile
        ) {

            $data['image_one'] =
                $this->image_one
                ->store('about', 'public');
        }

        if (
            $this->image_two
            instanceof TemporaryUploadedFile
        ) {

            $data['image_two'] =
                $this->image_two
                ->store('about', 'public');
        }

        if (
            $this->image_three
            instanceof TemporaryUploadedFile
        ) {

            $data['image_three'] =
                $this->image_three
                ->store('about', 'public');
        }

        if (
            $this->why_choose_image
            instanceof TemporaryUploadedFile
        ) {

            $data['why_choose_image'] =
                $this->why_choose_image
                ->store('about', 'public');
        }

        AboutPageModel::updateOrCreate(
            ['id' => 1],
            $data
        );

        session()->flash(
            'success',
            'About Page Updated Successfully.'
        );
    }

    public function render()
    {
        return view(
            'livewire.admin.pages.about-page',
            [
                'aboutSetting' =>
                    AboutPageModel::first()
            ]
        )->layout('layouts.app');
    }
}