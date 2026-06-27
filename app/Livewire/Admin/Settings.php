<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Setting;
use Livewire\WithFileUploads;

class Settings extends Component
{
     use WithFileUploads;
    public $website_name;
     public $website_logo;
     public $current_logo;
public $footer_logo;
public $google_tag;

    public $header_color = '#000000';
    public $footer_color = '#000000';
    public $button_color = '#000000';

    public $phone;
    public $email;
    public $address;

    public function mount()
    {
        $setting = Setting::first();

        if($setting){
            $this->fill($setting->toArray());
        }
    }

   
 
    
    public function save()
    {
        $this->validate([
        'website_name' => 'required',
      
        'email' => 'nullable|email',
    ]);

        $data = [
            'website_name'    => $this->website_name,
             'google_tag' => $this->google_tag,
            'header_color'    => $this->header_color,
            'footer_color'    => $this->footer_color,
            'button_color'    => $this->button_color,
            'phone'           => $this->phone,
            'email'           => $this->email,
            'address'         => $this->address,
        ];
 if ($this->website_logo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {

        $this->validate([
            'website_logo' => 'image|max:2048',
        ]);

        $data['website_logo'] = $this->website_logo->store('settings', 'public');
    }

    if ($this->footer_logo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {

        $this->validate([
            'footer_logo' => 'image|max:2048',
        ]);

        $data['footer_logo'] = $this->footer_logo->store('settings', 'public');
    }

        Setting::updateOrCreate(
            ['id' => 1],
            $data
        );

        session()->flash(
            'success',
            'Settings saved successfully.'
        );
    }
 

    public function render()
    {
        return view('livewire.admin.settings',[
             'setting' => Setting::first()
        ])
        ->layout('layouts.app');

    }
}