<?php

namespace App\Livewire\Admin\Seo;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SeoSetting;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $seoId;

    public $page_name = '';
    public $meta_title = '';
    public $meta_description = '';
    public $meta_keywords = '';
    public $meta_author = '';
    public $canonical_url = '';

    public $og_title = '';
    public $og_description = '';
    public $og_image = '';

    public $twitter_title = '';
    public $twitter_description = '';
    public $twitter_image = '';

    public $robots = 'index,follow';
    public $status = 1;

    public $search = '';

    public $isEdit = false;

    protected $rules = [
        'page_name' => 'required|string|max:255',
        'meta_title' => 'required|string|max:255',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate();

        SeoSetting::create([
            'page_name' => $this->page_name,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'meta_author' => $this->meta_author,
            'canonical_url' => $this->canonical_url,
            'og_title' => $this->og_title,
            'og_description' => $this->og_description,
            'og_image' => $this->og_image,
            'twitter_title' => $this->twitter_title,
            'twitter_description' => $this->twitter_description,
            'twitter_image' => $this->twitter_image,
            'robots' => $this->robots,
            'status' => $this->status,
        ]);

        session()->flash('success', 'SEO Added Successfully');

        $this->resetForm();
    }

    public function edit($id)
    {
        $seo = SeoSetting::findOrFail($id);

        $this->seoId = $seo->id;
        $this->page_name = $seo->page_name;
        $this->meta_title = $seo->meta_title;
        $this->meta_description = $seo->meta_description;
        $this->meta_keywords = $seo->meta_keywords;
        $this->meta_author = $seo->meta_author;
        $this->canonical_url = $seo->canonical_url;
        $this->og_title = $seo->og_title;
        $this->og_description = $seo->og_description;
        $this->og_image = $seo->og_image;
        $this->twitter_title = $seo->twitter_title;
        $this->twitter_description = $seo->twitter_description;
        $this->twitter_image = $seo->twitter_image;
        $this->robots = $seo->robots;
        $this->status = $seo->status;

        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        SeoSetting::findOrFail($this->seoId)->update([
            'page_name' => $this->page_name,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'meta_author' => $this->meta_author,
            'canonical_url' => $this->canonical_url,
            'og_title' => $this->og_title,
            'og_description' => $this->og_description,
            'og_image' => $this->og_image,
            'twitter_title' => $this->twitter_title,
            'twitter_description' => $this->twitter_description,
            'twitter_image' => $this->twitter_image,
            'robots' => $this->robots,
            'status' => $this->status,
        ]);

        session()->flash('success', 'SEO Updated Successfully');

        $this->resetForm();
    }

    public function delete($id)
    {
        SeoSetting::findOrFail($id)->delete();

        session()->flash('success', 'SEO Deleted Successfully');
    }

    public function resetForm()
    {
        $this->reset([
            'seoId',
            'page_name',
            'meta_title',
            'meta_description',
            'meta_keywords',
            'meta_author',
            'canonical_url',
            'og_title',
            'og_description',
            'og_image',
            'twitter_title',
            'twitter_description',
            'twitter_image',
        ]);

        $this->status = 1;
        $this->robots = 'index,follow';
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.seo.index', [
            'seoList' => SeoSetting::where(function ($query) {
                $query->where('page_name', 'like', '%' . $this->search . '%')
                      ->orWhere('meta_title', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10)
        ])->layout('layouts.app');
    }
}