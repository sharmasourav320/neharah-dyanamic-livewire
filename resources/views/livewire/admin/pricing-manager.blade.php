<div>
<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Pricing Manager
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

            {{-- Plan Title --}}
            <div>
                <label class="block mb-2 font-medium">
                    Plan Title
                </label>

                <input
                    type="text"
                    wire:model="title"
                    class="w-full border rounded-lg px-4 py-2">

                @error('title')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Price --}}
            <div>
                <label class="block mb-2 font-medium">
                    Price
                </label>

                <input
                    type="number"
                    step="0.01"
                    wire:model="price"
                    class="w-full border rounded-lg px-4 py-2">

                @error('price')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            {{-- Duration --}}
            <div>
                <label class="block mb-2 font-medium">
                    Duration
                </label>

                <input
                    type="text"
                    wire:model="duration"
                    placeholder="mo"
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

            {{-- Featured --}}
            <div>
                <label class="block mb-2 font-medium">
                    Featured Plan
                </label>

                <select
                    wire:model="is_featured"
                    class="w-full border rounded-lg px-4 py-2">

                    <option value="0">No</option>
                    <option value="1">Yes</option>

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

                    <option value="1">Active</option>
                    <option value="0">Inactive</option>

                </select>
            </div>

            {{-- Description --}}
            <div class="md:col-span-2">

                <label class="block mb-2 font-medium">
                    Description
                </label>

                <textarea
                    wire:model="description"
                    rows="4"
                    class="w-full border rounded-lg px-4 py-2"></textarea>

            </div>

            {{-- Features --}}
            <div class="md:col-span-2">

                <label class="block mb-2 font-medium">
                    Features
                </label>

                <textarea
                    wire:model="features"
                    rows="6"
                    placeholder="One feature per line"
                    class="w-full border rounded-lg px-4 py-2"></textarea>

                <small class="text-gray-500">
                    Enter one feature per line
                </small>

            </div>

        </div>

        <div class="mt-6">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">

                {{ $isEdit ? 'Update Pricing' : 'Add Pricing' }}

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
        Pricing Plans
    </h3>

    <input
        type="text"
        wire:model.live.debounce.300ms="search"
        placeholder="Search Pricing..."
        class="border rounded-lg px-4 py-2 w-72">

</div>

{{-- Table --}}
<div class="bg-white shadow-md rounded-xl mt-4 overflow-hidden">

    <table class="min-w-full divide-y divide-gray-200">

        <thead class="bg-gray-50">

            <tr>

                <th class="px-6 py-3 text-left">
                    ID
                </th>

                <th class="px-6 py-3 text-left">
                    Title
                </th>

                <th class="px-6 py-3 text-left">
                    Price
                </th>

                <th class="px-6 py-3 text-left">
                    Featured
                </th>

                <th class="px-6 py-3 text-left">
                    Status
                </th>

                <th class="px-6 py-3 text-left">
                    Actions
                </th>

            </tr>

        </thead>

        <tbody class="divide-y divide-gray-200">

            @forelse($pricings as $pricing)

                <tr>

                    <td class="px-6 py-4">
                        {{ $pricing->id }}
                    </td>

                    <td class="px-6 py-4 font-medium">
                        {{ $pricing->title }}
                    </td>

                    <td class="px-6 py-4">
                        ₹{{ number_format($pricing->price,2) }}/{{ $pricing->duration }}
                    </td>

                    <td class="px-6 py-4">

                        @if($pricing->is_featured)

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Featured
                            </span>

                        @else

                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs">
                                No
                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4">

                        @if($pricing->status)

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
                                wire:click="edit({{ $pricing->id }})"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

                                <i class="fas fa-edit"></i>

                            </button>

                            <button
                                wire:click="delete({{ $pricing->id }})"
                                onclick="return confirm('Delete Pricing Plan?')"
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

                        No Pricing Plans Found

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="p-4">
        {{ $pricings->links() }}
    </div>

</div>
</div>