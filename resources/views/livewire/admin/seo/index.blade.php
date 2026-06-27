<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        SEO Manager
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">

    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- seo Form --}}
    <div class="bg-white rounded-xl shadow-md p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">
            <div class="grid md:grid-cols-2 gap-6">

                {{-- Title --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Page Name
                    </label>

                    <input
                        type="text"
                               wire:model="page_name"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
                <div>
    <label class="block mb-2 font-medium">
        Meta Title
    </label>

    <input
        type="text"
        wire:model="meta_title"
        class="w-full border rounded-lg px-4 py-2">

    @error('meta_title')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div>
                 <label class="block mb-2 font-medium">
                     Meta Author
                    </label>

                    <input
                        type="text"
                               wire:model="meta_author"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
                {{-- Slug --}}
                <div>
                    <label class="block mb-2 font-medium">Meta Description</label>
                        <textarea wire:model="meta_description"
                                  class="w-full border rounded-lg px-4 py-2"
                                  rows="4"></textarea>
                </div>

                {{-- Category --}}
                <div>
                     <label class="block mb-2 font-medium">Meta Keywords</label>
                        <textarea wire:model="meta_keywords"
                                  class="w-full border rounded-lg px-4 py-2"
                                  rows="4"></textarea>
                </div>

                {{-- Tags --}}
                

                {{-- Sort Order --}}
                <div>
                    <label class="block mb-2 font-medium">
                       Canonical URL
                    </label>

                    <input
                        type="text"
                        wire:model="canonical_url"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
                 <div>
                    <label class="block mb-2 font-medium">
                       OG Title
                    </label>

                    <input
                       type="text" wire:model="og_title"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
                 <div>
                    <label class="block mb-2 font-medium">
                      OG Image URL
                    </label>

                    <input
                      type="text"
                               wire:model="og_image"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
  <div>
                     <label class="block mb-2 font-medium">OG Description</label>
                        <textarea wire:model="og_description"
                                  class="w-full border rounded-lg px-4 py-2"
                                  rows="4"></textarea>
                </div>
                
                 <div>
                    <label class="block mb-2 font-medium">
                     Twitter Title
                    </label>

                    <input
                      type="text"
                                wire:model="twitter_title"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block mb-2 font-medium">
                    Twitter Image URL
                    </label>

                    <input
                      type="text"
                              wire:model="twitter_image"
                        class="w-full border rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block mb-2 font-medium">
                    Twitter Description
                    </label>

                    <textarea  wire:model="twitter_description"
                                  class="w-full border rounded-lg px-4 py-2"
                                  rows="4"></textarea>
                </div>
                <div>
                    <label class="block mb-2 font-medium">
                   Robots
                    </label>

                    <select wire:model="robots"
                                class="form-select w-full border rounded-lg px-4 py-2">

                            <option value="index,follow">
                                Index Follow
                            </option>

                            <option value="noindex,nofollow">
                                No Index
                            </option>

                        </select>
                </div>
                {{-- Status --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Status
                    </label>

                    <select
                        wire:model="status"
                        class="w-full border rounded-lg px-4 py-2">

                        <option value="1">
                            Active
                        </option>

                        <option value="0">
                            Inactive
                        </option>

                    </select>
                </div>

                {{-- Featured Image --}}
              

            </div>

           

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg">

                   {{ $isEdit ? 'Update SEO' : 'Save SEO' }}

                </button>

                @if($isEdit)

                    <button
                        type="button"
                        wire:click="resetForm"
                        class="bg-gray-600 text-white px-6 py-2 rounded-lg ml-2">

                        Cancel

                    </button>

                @endif

            </div>

        </form>

    </div>

    {{-- Search --}}
    <div class="mt-8 flex justify-between items-center">

        <h3 class="text-xl font-semibold">
            seo List
        </h3>

        <input
            type="text"
            wire:model.live="search"
            placeholder="Search seo..."
            class="border rounded-lg px-4 py-2 w-72">

    </div>

    {{-- seo Table --}}
    <div class="bg-white shadow-md rounded-xl mt-4 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">ID</th>

                    <th class="px-6 py-3 text-left">Page</th>

                    <th class="px-6 py-3 text-left">Meta Title</th>

                    <th class="px-6 py-3 text-left">Status</th>

                    

                    <th class="px-6 py-3 text-left">Action</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($seoList  as $seo)

                    <tr>

                        <td class="px-6 py-4">

                           {{ $seo->id }}

                        </td>

                        <td class="px-6 py-4 font-medium">
                            {{ $seo->page_name }}
                        </td>

                        <td class="px-6 py-4">
                           {{ $seo->meta_title }}
                        </td>

                        <td class="px-6 py-4">

                            @if($seo->status)

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                    Active
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        

                        <td class="px-6 py-4">
    <div class="flex items-center gap-2">

        <button
            wire:click="edit({{ $seo->id }})"
            class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

            <i class="fas fa-edit"></i>

        </button>

        <button
            wire:click="delete({{ $seo->id }})"
            class="bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded flex items-center justify-center">

            <i class="fas fa-trash"></i>

        </button>

    </div>
</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-8 text-gray-500">

                            No seos Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $seoList->links() }}
        </div>

    </div>
 

 

 
</div>