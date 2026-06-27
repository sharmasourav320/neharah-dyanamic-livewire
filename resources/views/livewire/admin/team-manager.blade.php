<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Team Manager
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">

    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="block mb-2 font-medium">
                        Name
                    </label>

                    <input
                        type="text"
                        wire:model="name"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Designation
                    </label>

                    <input
                        type="text"
                        wire:model="designation"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Facebook URL
                    </label>

                    <input
                        type="text"
                        wire:model="facebook"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Instagram URL
                    </label>

                    <input
                        type="text"
                        wire:model="instagram"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        LinkedIn URL
                    </label>

                    <input
                        type="text"
                        wire:model="linkedin"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Sort Order
                    </label>

                    <input
                        type="number"
                        wire:model="sort_order"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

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

                <div>
                    <label class="block mb-2 font-medium">
                        Team Image
                    </label>

                    <input
                        type="file"
                        wire:model="image"
                        accept="image/*"
                        class="w-full border rounded-lg px-4 py-2">
                </div>

            </div>

            <div class="mt-4">

                @if($image)

                    @if(is_string($image))

                        <img
                            src="{{ asset('storage/'.$image) }}"
                            class="h-24 rounded-lg border">

                    @else

                        <img
                            src="{{ $image->temporaryUrl() }}"
                            class="h-24 rounded-lg border">

                    @endif

                @endif

            </div>

            <div class="mt-6">

                <label class="block mb-2 font-medium">
                    Description
                </label>

                <textarea
                    wire:model="description"
                    rows="4"
                    class="w-full border rounded-lg px-4 py-2"></textarea>

            </div>

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg">

                    {{ $isEdit ? 'Update Team Member' : 'Add Team Member' }}

                </button>

                @if($isEdit)

                    <button
                        type="button"
                        wire:click="resetForm"
                        class="bg-gray-500 text-white px-6 py-2 rounded-lg ml-2">

                        Cancel

                    </button>

                @endif

            </div>

        </form>

    </div>

    {{-- Search --}}
    <div class="mt-8 flex justify-between items-center">

        <h3 class="text-xl font-semibold">
            Team Members
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search Team..."
            class="border rounded-lg px-4 py-2 w-72">

    </div>

    {{-- Table --}}
    <div class="bg-white shadow-md rounded-xl mt-4 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">Image</th>

                    <th class="px-6 py-3 text-left">Name</th>

                    <th class="px-6 py-3 text-left">Designation</th>

                    <th class="px-6 py-3 text-left">Status</th>

                    <th class="px-6 py-3 text-left">Sort</th>

                    <th class="px-6 py-3 text-left">Action</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($teams as $team)

                    <tr>

                        <td class="px-6 py-4">

                            @if($team->image)

                                <img
                                    src="{{ asset('storage/'.$team->image) }}"
                                    class="h-14 w-14 rounded-full object-cover">

                            @endif

                        </td>

                        <td class="px-6 py-4">
                            {{ $team->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $team->designation }}
                        </td>

                        <td class="px-6 py-4">

                            @if($team->status)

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
                            {{ $team->sort_order }}
                        </td>

                        <td class="px-6 py-4">
 <div class="flex items-center gap-2">
                            <button
                                wire:click="edit({{ $team->id }})"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

            <i class="fas fa-edit"></i>
                            </button>

                            <button
                                wire:click="delete({{ $team->id }})"
                               class="bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded flex items-center justify-center">

            <i class="fas fa-trash"></i>

                            </button>
</div>
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-6 text-gray-500">

                            No Team Members Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $teams->links() }}
        </div>

    </div>

</div>