<?php

namespace App\Livewire\Admin;

use App\Models\Pricing;
use Livewire\Component;
use Livewire\WithPagination;

class PricingManager extends Component
{
    use WithPagination;

    public $title;
    public $price;
    public $duration;
    public $description;

    public $features = [];

    public $featureInput;

    public $is_popular = false;
    public $status = true;
    public $sort_order = 0;

    public $pricingId;
    public $isEdit = false;
    public $search = '';

    protected $rules = [

        'title' => 'required',
        'price' => 'required|numeric',
        'duration' => 'required',
        'sort_order' => 'required|integer',
    ];

    public function addFeature()
    {
        if($this->featureInput){

            $this->features[] =
                $this->featureInput;

            $this->featureInput = '';
        }
    }

    public function removeFeature($index)
    {
        unset($this->features[$index]);

        $this->features =
            array_values($this->features);
    }

    public function save()
    {
        $this->validate();

        Pricing::create([

            'title' => $this->title,
            'price' => $this->price,
            'duration' => $this->duration,
            'description' => $this->description,
            'features' => $this->features,
            'is_popular' => $this->is_popular,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ]);

        $this->resetForm();

        session()->flash(
            'success',
            'Pricing Added Successfully'
        );
    }

    public function edit($id)
    {
        $pricing = Pricing::findOrFail($id);

        $this->pricingId = $pricing->id;
        $this->title = $pricing->title;
        $this->price = $pricing->price;
        $this->duration = $pricing->duration;
        $this->description = $pricing->description;
        $this->features = $pricing->features ?? [];
        $this->is_popular = $pricing->is_popular;
        $this->status = $pricing->status;
        $this->sort_order = $pricing->sort_order;

        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        Pricing::findOrFail($this->pricingId)
            ->update([

                'title' => $this->title,
                'price' => $this->price,
                'duration' => $this->duration,
                'description' => $this->description,
                'features' => $this->features,
                'is_popular' => $this->is_popular,
                'status' => $this->status,
                'sort_order' => $this->sort_order,
            ]);

        $this->resetForm();

        session()->flash(
            'success',
            'Pricing Updated Successfully'
        );
    }

    public function delete($id)
    {
        Pricing::findOrFail($id)->delete();

        session()->flash(
            'success',
            'Pricing Deleted'
        );
    }

    public function resetForm()
    {
        $this->reset();

        $this->status = true;
        $this->sort_order = 0;
        $this->features = [];
        $this->isEdit = false;
    }

    public function render()
{
    return view('livewire.admin.pricing-manager', [
        'pricings' => Pricing::where(
            'title',
            'like',
            '%'.$this->search.'%'
        )
        ->orderBy('sort_order')
        ->paginate(10)
    ])->layout('layouts.app');
}
}