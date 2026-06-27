<div>

    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Testimonial Manager
        </h2>
    </x-slot>

    {{-- Success Message --}}
    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-md p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Name --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Name
                    </label>

                    <input
                        type="text"
                        wire:model="name"
                        class="w-full border rounded-lg px-4 py-2">

                    @error('name')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Designation --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Designation
                    </label>

                    <input
                        type="text"
                        wire:model="designation"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                {{-- Company --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Company
                    </label>

                    <input
                        type="text"
                        wire:model="company"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                {{-- Rating --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Rating
                    </label>

                    <select
                        wire:model="rating"
                        class="w-full border rounded-lg px-4 py-2">

                        <option value="1">1 Star</option>
                        <option value="2">2 Star</option>
                        <option value="3">3 Star</option>
                        <option value="4">4 Star</option>
                        <option value="5">5 Star</option>

                    </select>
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

                {{-- Image Upload --}}
                <div class="md:col-span-2">

                    <label class="block mb-2 font-medium">
                        User Image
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
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                    @enderror

                    @if($image)

                        <div class="mt-4">

                            @if(is_string($image))

                                <img
                                    src="{{ asset('storage/'.$image) }}"
                                    class="h-24 w-24 rounded-full border object-cover">

                            @else

                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    class="h-24 w-24 rounded-full border object-cover">

                            @endif

                        </div>

                    @endif

                </div>

                {{-- Description --}}
                <div class="md:col-span-2">

                    <label class="block mb-2 font-medium">
                        Description
                    </label>

                    <textarea
                        wire:model="description"
                        rows="5"
                        class="w-full border rounded-lg px-4 py-2"></textarea>

                    @error('description')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">

                    {{ $isEdit ? 'Update Testimonial' : 'Add Testimonial' }}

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
            Testimonials
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search Testimonials..."
            class="border rounded-lg px-4 py-2 w-72">

    </div>

    {{-- Table --}}
    <div class="bg-white shadow-md rounded-xl mt-4 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">
                        Image
                    </th>

                    <th class="px-6 py-3 text-left">
                        Name
                    </th>

                    <th class="px-6 py-3 text-left">
                        Designation
                    </th>

                    <th class="px-6 py-3 text-left">
                        Rating
                    </th>

                    <th class="px-6 py-3 text-left">
                        Status
                    </th>

                    <th class="px-6 py-3 text-left">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($testimonials as $testimonial)

                    <tr>

                        <td class="px-6 py-4">

                            @if($testimonial->image)

                                <img
                                    src="{{ asset('storage/'.$testimonial->image) }}"
                                    class="h-14 w-14 rounded-full object-cover border">

                            @endif

                        </td>

                        <td class="px-6 py-4 font-medium">
                            {{ $testimonial->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $testimonial->designation }}
                        </td>

                        <td class="px-6 py-4">

                            @for($i=1;$i<=$testimonial->rating;$i++)
                                ⭐
                            @endfor

                        </td>

                        <td class="px-6 py-4">

                            @if($testimonial->status)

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

                            <div class="flex gap-2">

                                <button
                                    wire:click="edit({{ $testimonial->id }})"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <button
                                    wire:click="delete({{ $testimonial->id }})"
                                    onclick="return confirm('Delete Testimonial?')"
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

                            No Testimonials Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $testimonials->links() }}
        </div>

    </div>

</div>