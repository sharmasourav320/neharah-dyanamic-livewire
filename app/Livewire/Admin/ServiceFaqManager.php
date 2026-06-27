<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Service;
use App\Models\ServiceFaq;

class ServiceFaqManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $faqId;

    public $service_id;

    public $question;

    public $answer;

    public $sort_order = 0;

    public $status = 1;

    public $search = '';

    public $isEdit = false;

    protected function rules()
    {
        return [
            'service_id' => 'required|exists:services,id',
            'question'   => 'required|string|max:255',
            'answer'     => 'required',
            'status'     => 'required',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate();

        ServiceFaq::create([
            'service_id' => $this->service_id,
            'question'   => $this->question,
            'answer'     => $this->answer,
            'sort_order' => $this->sort_order,
            'status'     => $this->status,
        ]);

        session()->flash('success', 'FAQ Added Successfully');

        $this->resetForm();
    }

    public function edit($id)
    {
        $faq = ServiceFaq::findOrFail($id);

        $this->faqId      = $faq->id;
        $this->service_id = $faq->service_id;
        $this->question   = $faq->question;
        $this->answer     = $faq->answer;
        $this->sort_order = $faq->sort_order;
        $this->status     = $faq->status;

        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        ServiceFaq::findOrFail($this->faqId)
            ->update([
                'service_id' => $this->service_id,
                'question'   => $this->question,
                'answer'     => $this->answer,
                'sort_order' => $this->sort_order,
                'status'     => $this->status,
            ]);

        session()->flash('success', 'FAQ Updated Successfully');

        $this->resetForm();
    }

    public function delete($id)
    {
        ServiceFaq::findOrFail($id)->delete();

        session()->flash('success', 'FAQ Deleted Successfully');
    }

    public function resetForm()
    {
        $this->reset([
            'faqId',
            'service_id',
            'question',
            'answer',
            'sort_order'
        ]);

        $this->status = 1;

        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.service-faq-manager', [

            'services' => Service::where('status', 1)
                ->orderBy('title')
                ->get(),

            'faqs' => ServiceFaq::with('service')
                ->where(function ($query) {

                    $query->where(
                        'question',
                        'like',
                        '%' . $this->search . '%'
                    )

                    ->orWhereHas('service', function ($q) {

                        $q->where(
                            'title',
                            'like',
                            '%' . $this->search . '%'
                        );

                    });

                })
                ->orderBy('sort_order')
                ->paginate(10)

        ])->layout('layouts.app');
    }
}