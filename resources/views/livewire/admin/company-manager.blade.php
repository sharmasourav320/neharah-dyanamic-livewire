<div>

    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Company Manager
        </h2>
    </x-slot>

    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-4 gap-4">

                <div>
                    <label>Company Name</label>

                    <input
                        type="text"
                        wire:model="name"
                        class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label>Logo</label>

                    <input
                        type="file"
                        wire:model="logo"
                        class="w-full border rounded-lg p-2">

                    <div wire:loading wire:target="logo">
                        Uploading...
                    </div>

                    @if($logo)

                        <div class="mt-2">

                            @if(is_string($logo))

                                <img
                                    src="{{ asset('storage/'.$logo) }}"
                                    class="h-20 border rounded bg-black">

                            @else

                                <img
                                    src="{{ $logo->temporaryUrl() }}"
                                    class="h-20 border rounded bg-black">

                            @endif

                        </div>

                    @endif
                </div>

                <div>
                    <label>Sort Order</label>

                    <input
                        type="number"
                        wire:model="sort_order"
                        class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label>Status</label>

                    <select
                        wire:model="status"
                        class="w-full border rounded-lg p-2">

                        <option value="1">
                            Active
                        </option>

                        <option value="0">
                            Inactive
                        </option>

                    </select>
                </div>

            </div>

            <div class="mt-4">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded">

                    {{ $isEdit ? 'Update Company' : 'Add Company' }}

                </button>

                @if($isEdit)

                    <button
                        type="button"
                        wire:click="resetForm"
                        class="bg-gray-500 text-white px-5 py-2 rounded ml-2">

                        Cancel

                    </button>

                @endif

            </div>

        </form>

    </div>

    <div class="bg-white rounded-xl shadow mt-6">

        <div class="p-4 border-b flex justify-between items-center">

            <h3 class="font-semibold">
                Company List
            </h3>

            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search Company..."
                class="border rounded-lg px-4 py-2">

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="p-3 text-left">
                            Logo
                        </th>

                        <th class="p-3 text-left">
                            Name
                        </th>

                        <th class="p-3 text-left">
                            Status
                        </th>

                        <th class="p-3 text-left">
                            Sort
                        </th>

                        <th class="p-3 text-left">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($companies as $company)

                        <tr class="border-t">

                            <td class="p-3">

                                @if($company->logo)

                                    <img
                                        src="{{ asset('storage/'.$company->logo) }}"
                                        class="h-14 rounded border bg-black">

                                @endif

                            </td>

                            <td class="p-3">
                                {{ $company->name }}
                            </td>

                            <td class="p-3">

                                @if($company->status)

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                        Active
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td class="p-3">
                                {{ $company->sort_order }}
                            </td>

                            <td class="p-3">

                                <div class="flex gap-2">

                                    <button
                                        wire:click="edit({{ $company->id }})"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white w-10 h-10 rounded flex items-center justify-center">

                                        <i class="fas fa-edit"></i>

                                    </button>

                                    <button
                                        wire:click="delete({{ $company->id }})"
                                        class="bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded flex items-center justify-center">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center p-6">

                                No Companies Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-4 border-t">
            {{ $companies->links() }}
        </div>

    </div>

</div>