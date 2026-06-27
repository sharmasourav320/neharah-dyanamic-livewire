<div>
<x-slot name="header">
    <h2 class="text-2xl font-bold">
        History Manager
    </h2>
</x-slot>

<div>

    <div class="bg-white p-6 rounded-lg shadow">

        <form wire:submit="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid grid-cols-2 gap-4">

                <input
                    type="text"
                    wire:model="year"
                    placeholder="Year"
                    class="border rounded-lg">

                <input
                    type="number"
                    wire:model="sort_order"
                    placeholder="Sort Order"
                    class="border rounded-lg">

            </div>

            <textarea
                wire:model="description"
                rows="5"
                placeholder="Description"
                class="border rounded-lg w-full mt-4">
            </textarea>

            <div class="mt-4">

                <label>

                    <input
                        type="checkbox"
                        wire:model="status">

                    Active

                </label>

            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded mt-4">

                {{ $isEdit ? 'Update' : 'Save' }}

            </button>

        </form>

    </div>

    <div class="mt-8 flex justify-between">

        <h3 class="text-xl font-semibold">
            History List
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search"
            class="border rounded-lg px-4 py-2">

    </div>

    <div class="bg-white rounded-xl shadow mt-4 overflow-hidden">

        <table class="min-w-full">

            <thead>

                <tr>

                    <th class="px-4 py-3">Year</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($histories as $history)

                <tr>

                    <td class="px-4 py-3">
                        {{ $history->year }}
                    </td>

                    <td class="px-4 py-3">
                        {{ Str::limit($history->description, 100) }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $history->status ? 'Active' : 'Inactive' }}
                    </td>

                    <td class="px-4 py-3">

                        <button
                            wire:click="edit({{ $history->id }})"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">

                            <i class="fas fa-edit"></i>

                        </button>

                        <button
                            wire:click="delete({{ $history->id }})"
                            class="bg-red-600 text-white px-3 py-1 rounded">

                          <i class="fas fa-trash"></i>

                        </button>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <div class="p-4">

            {{ $histories->links() }}

        </div>

    </div>

</div>    {{-- The Master doesn't talk, he acts. --}}
</div>
