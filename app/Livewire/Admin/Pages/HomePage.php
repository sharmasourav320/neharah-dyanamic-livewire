<?php

namespace App\Livewire\Admin\Pages;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\HomePage as HomePageModel;

class HomePage extends Component
{
    use WithFileUploads;

    public $banner_heading;
    public $banner_text;
    public $banner_design_one;
    public $banner_design_two;
    public $banner_design_three;

    public $banner_arrow_content;
    public $banner_arrow_link;
    public $banner_button_content;

    public $button_inside_image;
    public $banner_image;

    public $about_us_heading;
    public $about_bottom_content;

    public $about_us_our_mission;
    public $about_us_our_vision;

    public $about_image_1;
    public $about_image_2;
    public $about_background_image;

    public $get_in_touch_content;

    public $homePage;

    public function mount()
    {
        $this->homePage = HomePageModel::first();

        if ($this->homePage) {
            $this->fill($this->homePage->toArray());
        }
    }

    public function save()
    {
        $data = [
            'banner_heading' => $this->banner_heading,
            'banner_text' => $this->banner_text,
            'banner_design_one' => $this->banner_design_one,
            'banner_design_two' => $this->banner_design_two,
            'banner_design_three' => $this->banner_design_three,

            'banner_arrow_content' => $this->banner_arrow_content,
            'banner_arrow_link' => $this->banner_arrow_link,
            'banner_button_content' => $this->banner_button_content,

            'about_us_heading' => $this->about_us_heading,
            'about_bottom_content' => $this->about_bottom_content,

            'about_us_our_mission' => $this->about_us_our_mission,
            'about_us_our_vision' => $this->about_us_our_vision,

            'get_in_touch_content' => $this->get_in_touch_content,
        ];

        if ($this->button_inside_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $data['button_inside_image'] =
                $this->button_inside_image->store('home', 'public');
        }

        if ($this->banner_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $data['banner_image'] =
                $this->banner_image->store('home', 'public');
        }

        if ($this->about_image_1 instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $data['about_image_1'] =
                $this->about_image_1->store('home', 'public');
        }

        if ($this->about_image_2 instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $data['about_image_2'] =
                $this->about_image_2->store('home', 'public');
        }

        if ($this->about_background_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $data['about_background_image'] =
                $this->about_background_image->store('home', 'public');
        }

        HomePageModel::updateOrCreate(
            ['id' => 1],
            $data
        );

        session()->flash('success', 'Home Page Updated Successfully.');
    }

    public function render()
    {
        return view('livewire.admin.pages.home-page',[
         'homeSetting' =>  HomePageModel::first()
        ])->layout('layouts.app');
    }
}