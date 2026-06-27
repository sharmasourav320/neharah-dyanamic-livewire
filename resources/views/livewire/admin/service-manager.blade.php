<div>

    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Service Manager
        </h2>
    </x-slot>

    {{-- Success Message --}}
    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Title --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Service Title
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

                {{-- Image --}}
                <div class="md:col-span-2">

                    <label class="block mb-2 font-medium">
                        Service Image
                    </label>

                    <input
                        type="file"
                        wire:model="image"
                        accept="image/*"
                        class="w-full border rounded-lg px-4 py-2">

                    <div
                        wire:loading
                        wire:target="image"
                        class="text-blue-600 mt-2">

                        Uploading...

                    </div>

                    @error('image')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    @if($image)

                        <div class="mt-4">

                            @if(is_string($image))

                                <img
                                    src="{{ asset('storage/'.$image) }}"
                                    class="h-32 rounded-lg border">

                            @else

                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    class="h-32 rounded-lg border">

                            @endif

                        </div>

                    @endif

                </div>

                {{-- Short Description --}}
                <div class="md:col-span-2">

                    <label class="block mb-2 font-medium">
                        Short Description
                    </label>

                    <textarea
                        wire:model="short_description"
                        rows="3"
                        class="w-full border rounded-lg px-4 py-2"></textarea>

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

            </div>

            {{-- CKEditor --}}
            <div class="mt-6">

                <label class="block mb-2 font-medium">
                    Service Description
                </label>

                <div wire:ignore>

                    <textarea id="editor"></textarea>

                </div>

            </div>

            {{-- Buttons --}}
            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">

                    {{ $isEdit ? 'Update Service' : 'Add Service' }}

                </button>

                @if($isEdit)

                    <button
                        type="button"
                        wire:click="resetForm"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg ml-2">

                        Cancel

                    </button>

                @endif

            </div>

        </form>

    </div>

    {{-- Search --}}
    <div class="mt-8 flex justify-between items-center">

        <h3 class="text-xl font-semibold">
            Service List
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search Service..."
            class="border rounded-lg px-4 py-2 w-72">

    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow mt-4 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">
                        Image
                    </th>

                    <th class="px-6 py-3 text-left">
                        Title
                    </th>

                    <th class="px-6 py-3 text-left">
                        Status
                    </th>

                    <th class="px-6 py-3 text-left">
                        Sort
                    </th>

                    <th class="px-6 py-3 text-left">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($services as $service)

                    <tr>

                        <td class="px-6 py-4">

                            @if($service->image)

                                <img
                                    src="{{ asset('storage/'.$service->image) }}"
                                    class="h-16 w-24 object-cover rounded">

                            @endif

                        </td>

                        <td class="px-6 py-4 font-medium">
                            {{ $service->title }}
                        </td>

                        <td class="px-6 py-4">

                            @if($service->status)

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
                            {{ $service->sort_order }}
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex gap-2">

                                <button
                                    wire:click="edit({{ $service->id }})"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <button
                                    wire:click="delete({{ $service->id }})"
                                    onclick="return confirm('Delete Service?')"
                                    class="bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded flex items-center justify-center">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="text-center py-8 text-gray-500">

                            No Services Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $services->links() }}
        </div>

    </div>

    {{-- CKEditor Script --}}
   @push('scripts')
<script>

let editor;

document.addEventListener('livewire:init', () => {

    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(newEditor => {

            editor = newEditor;

            editor.model.document.on('change:data', () => {

                @this.set(
                    'description',
                    editor.getData()
                );

            });

        });

    Livewire.on('editor-content', (event) => {

        if(editor){
            editor.setData(event.content ?? '');
        }

    });

});

</script>
@endpush

</div>