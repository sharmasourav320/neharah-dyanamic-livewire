<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Blog Manager
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">

    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Blog Form --}}
    <div class="bg-white rounded-xl shadow-md p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Title --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Blog Title
                    </label>

                    <input
                        type="text"
                        wire:model.live="title"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                {{-- Slug --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Slug
                    </label>

                    <input
                        type="text"
                        wire:model="slug"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                {{-- Category --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Category
                    </label>

                    <input
                        type="text"
                        wire:model="category"
                        placeholder="Marketing"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                {{-- Tags --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Tags
                    </label>

                    <input
                        type="text"
                        wire:model="tags"
                        placeholder="Business, Marketing"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                {{-- Sort Order --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Sort Order
                    </label>

                    <input
                        type="number"
                        wire:model="sort_order"
                        class="w-full border rounded-lg px-4 py-2">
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
                <div class="md:col-span-2">
                    <label class="block mb-2 font-medium">
                        Featured Image
                    </label>

                    <input
                        type="file"
                        wire:model="featured_image"
                        accept="image/*"
                        class="w-full border rounded-lg px-4 py-2">

                    <div wire:loading wire:target="featured_image"
                         class="text-blue-600 mt-2">
                        Uploading...
                    </div>

                    <div class="mt-4">

                        @if($featured_image)

                            @if(is_string($featured_image))

                                <img
                                    src="{{ asset('storage/'.$featured_image) }}"
                                    class="h-32 rounded-lg border">

                            @else

                                <img
                                    src="{{ $featured_image->temporaryUrl() }}"
                                    class="h-32 rounded-lg border">

                            @endif

                        @endif

                    </div>
                </div>

            </div>

            {{-- Content --}}
            <div class="mt-6">

                 
<div class="mt-6">

    <label class="block mb-2 font-medium">
        Blog Content
    </label>

    <div wire:ignore>
        <textarea id="editor" ></textarea>
    </div>

</div>
                <!-- <textarea
                    wire:model="content"
                    rows="10"
                    class="w-full border rounded-lg px-4 py-2"></textarea> -->

            </div>

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg">

                    {{ $isEdit ? 'Update Blog' : 'Add Blog' }}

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
            Blog List
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search Blog..."
            class="border rounded-lg px-4 py-2 w-72">

    </div>

    {{-- Blog Table --}}
    <div class="bg-white shadow-md rounded-xl mt-4 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">Image</th>

                    <th class="px-6 py-3 text-left">Title</th>

                    <th class="px-6 py-3 text-left">Category</th>

                    <th class="px-6 py-3 text-left">Status</th>

                    <th class="px-6 py-3 text-left">Created</th>

                    <th class="px-6 py-3 text-left">Action</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($blogs as $blog)

                    <tr>

                        <td class="px-6 py-4">

                            @if($blog->featured_image)

                                <img
                                    src="{{ asset('storage/'.$blog->featured_image) }}"
                                    class="h-16 w-24 object-cover rounded">

                            @endif

                        </td>

                        <td class="px-6 py-4 font-medium">
                            {{ $blog->title }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $blog->category }}
                        </td>

                        <td class="px-6 py-4">

                            @if($blog->status)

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
                            {{ $blog->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4">
    <div class="flex items-center gap-2">

        <button
            wire:click="edit({{ $blog->id }})"
            class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

            <i class="fas fa-edit"></i>

        </button>

        <button
            wire:click="delete({{ $blog->id }})"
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

                            No Blogs Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $blogs->links() }}
        </div>

    </div>
 

@push('scripts')
<script>

let editor;

document.addEventListener('DOMContentLoaded', function () {

    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(newEditor => {

            editor = newEditor;

            editor.model.document.on('change:data', () => {
                @this.set('content', editor.getData());
            });

        });

});

document.addEventListener('livewire:init', () => {

    Livewire.on('setEditorContent', (event) => {

        console.log(event);

        if(editor){
            editor.setData(event.content ?? '');
        }

    });

});

</script>
@endpush

 
</div>