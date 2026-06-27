<?php

namespace App\Livewire\Admin;

use App\Models\SectionStyle;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class SectionStyleManager extends Component
{
    use WithPagination, WithFileUploads;

    public $styleId;

    public $section_name;

    public $background_type='color';

    public $background_color='#ffffff';

    public $background_image;

    public $text_color='#000000';

    public $status=true;

    public $search='';

    public $isEdit=false;

    protected $rules = [

        'section_name'=>'required',

    ];

    public function save()
    {
        $this->validate();

        $image = null;

        if($this->background_image)
        {
            $image = $this->background_image
                ->store('section-style','public');
        }

        SectionStyle::create([

            'section_name'=>$this->section_name,
            'background_type'=>$this->background_type,
            'background_color'=>$this->background_color,
            'background_image'=>$image,
            'text_color'=>$this->text_color,
            'status'=>$this->status,

        ]);

        $this->resetForm();
    }

    public function edit($id)
    {
        $style = SectionStyle::findOrFail($id);

        $this->styleId = $style->id;

        $this->section_name = $style->section_name;
        $this->background_type = $style->background_type;
        $this->background_color = $style->background_color;
        $this->text_color = $style->text_color;
        $this->status = $style->status;

        $this->isEdit = true;
    }

    public function update()
    {
        $style = SectionStyle::findOrFail($this->styleId);

        $data = [

            'section_name'=>$this->section_name,
            'background_type'=>$this->background_type,
            'background_color'=>$this->background_color,
            'text_color'=>$this->text_color,
            'status'=>$this->status,

        ];

        if($this->background_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
        {
            $data['background_image'] =
                $this->background_image
                ->store('section-style','public');
        }

        $style->update($data);

        $this->resetForm();
    }

    public function delete($id)
    {
        SectionStyle::findOrFail($id)->delete();
    }

    public function resetForm()
    {
        $this->reset();

        $this->background_type='color';
        $this->background_color='#ffffff';
        $this->text_color='#000000';
        $this->status=true;
    }

    public function render()
    {
        return view('livewire.admin.section-style-manager',[

            'styles'=>SectionStyle::where(
                'section_name',
                'like',
                "%{$this->search}%"
            )->paginate(10)

        ])->layout('layouts.app');
    }
}