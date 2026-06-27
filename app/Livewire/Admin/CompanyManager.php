<?php

namespace App\Livewire\Admin;

use App\Models\Company;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CompanyManager extends Component
{
    use WithFileUploads, WithPagination;

    protected string $paginationTheme = 'tailwind';

    public $name;
    public $logo;
    public $status = true;
    public $sort_order = 0;

    public $companyId;
    public $isEdit = false;

    public $search = '';

    protected $rules = [
        'name' => 'required|min:2',
        'logo' => 'nullable|mimes:png,jpg,jpeg,webp,svg|max:2048',
        'status' => 'required',
        'sort_order' => 'required|integer',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate();

        $logoPath = null;

        if ($this->logo instanceof TemporaryUploadedFile) {
            $logoPath = $this->logo->store('companies', 'public');
        }

        Company::create([
            'name' => $this->name,
            'logo' => $logoPath,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ]);

        $this->resetForm();

        session()->flash('success', 'Company Added Successfully');
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);

        $this->companyId = $company->id;
        $this->name = $company->name;
        $this->logo = $company->logo;
        $this->status = $company->status;
        $this->sort_order = $company->sort_order;

        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $company = Company::findOrFail($this->companyId);

        $data = [
            'name' => $this->name,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];

        if ($this->logo instanceof TemporaryUploadedFile) {

            if ($company->logo &&
                Storage::disk('public')->exists($company->logo)) {

                Storage::disk('public')->delete($company->logo);
            }

            $data['logo'] = $this->logo->store(
                'companies',
                'public'
            );
        }

        $company->update($data);

        $this->resetForm();

        session()->flash('success', 'Company Updated Successfully');
    }

    public function delete($id)
    {
        $company = Company::findOrFail($id);

        if ($company->logo &&
            Storage::disk('public')->exists($company->logo)) {

            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        session()->flash('success', 'Company Deleted Successfully');
    }

    public function resetForm()
    {
        $this->reset([
            'name',
            'logo',
            'companyId'
        ]);

        $this->status = true;
        $this->sort_order = 0;
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.company-manager', [

            'companies' => Company::query()

                ->where('name', 'like', '%' . $this->search . '%')

                ->orderBy('sort_order')

                ->paginate(10)

        ])->layout('layouts.app');
    }
}