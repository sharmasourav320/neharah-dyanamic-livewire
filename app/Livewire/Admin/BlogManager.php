<?php

namespace App\Livewire\Admin;

use App\Models\Blog;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogManager extends Component
{
    use WithPagination, WithFileUploads;

    protected string $paginationTheme = 'tailwind';

    public $blogId;

    public $title;
    public $slug;
    public $category;

    public $featured_image;

   public $content = '';

    public $tags;

    public $status = true;
    public $sort_order = 0;

    public $search = '';

    public $isEdit = false;

    protected $rules = [
        'title' => 'required',
        'content' => 'required',
    ];

    public function updatedTitle()
    {
        if (!$this->isEdit) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function save()
    {
        $this->validate();

        $imagePath = null;

        if ($this->featured_image) {
            $imagePath = $this->featured_image
                ->store('blogs', 'public');
        }

        Blog::create([
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'featured_image' => $imagePath,
            'content' => $this->content,
            'tags' => $this->tags,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ]);

        $this->resetForm();

        session()->flash('success', 'Blog Added Successfully');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        $this->blogId = $blog->id;

        $this->title = $blog->title;
        $this->slug = $blog->slug;
        $this->category = $blog->category;

        $this->featured_image = $blog->featured_image;

        $this->content = $blog->content;

        $this->tags = $blog->tags;

        $this->status = $blog->status;
        $this->sort_order = $blog->sort_order;

        $this->isEdit = true;
        
        $this->dispatch('setEditorContent', content: $this->content);
        
    }

    public function update()
    {
        $blog = Blog::findOrFail($this->blogId);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'content' => $this->content,
            'tags' => $this->tags,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];

        if ($this->featured_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {

            if ($blog->featured_image) {
                Storage::disk('public')
                    ->delete($blog->featured_image);
            }

            $data['featured_image'] =
                $this->featured_image
                    ->store('blogs', 'public');
        }

        $blog->update($data);

        $this->resetForm();

        session()->flash('success', 'Blog Updated Successfully');
    }

    public function delete($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->featured_image) {
            Storage::disk('public')
                ->delete($blog->featured_image);
        }

        $blog->delete();

        session()->flash('success', 'Blog Deleted Successfully');
    }

    public function resetForm()
    {
        $this->reset();

        $this->status = true;
        $this->sort_order = 0;
        $this->isEdit = false;
    }

    public function render()
    {
        return view('livewire.admin.blog-manager', [

            'blogs' => Blog::query()

                ->where(function ($query) {
                    $query->where('title', 'like', "%{$this->search}%")
                        ->orWhere('category', 'like', "%{$this->search}%");
                })

                ->orderBy('sort_order')
                ->paginate(10)

        ])->layout('layouts.app');
    }
}