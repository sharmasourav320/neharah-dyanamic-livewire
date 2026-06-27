<div>
  <x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Section Style Manager
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">

    @if(session()->has('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Section --}}
    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="text-xl font-semibold mb-6">
            {{ $isEdit ? 'Update Section Style' : 'Add Section Style' }}
        </h3>

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Section Name --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Section Name
                    </label>

                    <input
                        type="text"
                        wire:model="section_name"
                        placeholder="home-banner"
                        class="w-full border rounded-lg px-4 py-2">

                    @error('section_name')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Background Type --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Background Type
                    </label>

                    <select
                        wire:model.live="background_type"
                        class="w-full border rounded-lg px-4 py-2">

                        <option value="color">
                            Color
                        </option>

                        <option value="image">
                            Image
                        </option>

                    </select>
                </div>

                {{-- Background Color --}}
                @if($background_type == 'color')

                <div>
                    <label class="block mb-2 font-medium">
                        Background Color
                    </label>

                    <input
                        type="color"
                        wire:model="background_color"
                        class="w-24 h-12 border rounded">
                </div>

                @endif

                {{-- Background Image --}}
                @if($background_type == 'image')

                <div>
                    <label class="block mb-2 font-medium">
                        Background Image
                    </label>

                    <input
                        type="file"
                        wire:model="background_image"
                        class="w-full border rounded-lg px-4 py-2">

                    <div wire:loading wire:target="background_image">
                        Uploading...
                    </div>

                    @if($background_image)

                        @if(is_string($background_image))

                            <img
                                src="{{ asset('storage/'.$background_image) }}"
                                class="h-24 mt-3 rounded border">

                        @else

                            <img
                                src="{{ $background_image->temporaryUrl() }}"
                                class="h-24 mt-3 rounded border">

                        @endif

                    @endif

                </div>

                @endif

                {{-- Text Color --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Text Color
                    </label>

                    <input
                        type="color"
                        wire:model="text_color"
                        class="w-24 h-12 border rounded">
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

            <div class="mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                    {{ $isEdit ? 'Update Style' : 'Save Style' }}

                </button>

                @if($isEdit)

                <button
                    type="button"
                    wire:click="resetForm"
                    class="bg-gray-600 text-white px-6 py-3 rounded-lg ml-2">

                    Cancel

                </button>

                @endif

            </div>

        </form>

    </div>

    {{-- Search --}}
    <div class="mt-8 flex justify-between">

        <h3 class="text-xl font-semibold">
            Section Style List
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search Section..."
            class="border rounded-lg px-4 py-2">

    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow mt-4 overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="px-4 py-3 text-left">
                        Section
                    </th>

                    <th class="px-4 py-3 text-left">
                        Type
                    </th>

                    <th class="px-4 py-3 text-left">
                        Background
                    </th>

                    <th class="px-4 py-3 text-left">
                        Text Color
                    </th>

                    <th class="px-4 py-3 text-left">
                        Status
                    </th>

                    <th class="px-4 py-3 text-left">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($styles as $style)

                <tr class="border-t">

                    <td class="px-4 py-3">
                        {{ $style->section_name }}
                    </td>

                    <td class="px-4 py-3">
                        {{ ucfirst($style->background_type) }}
                    </td>

                    <td class="px-4 py-3">

                        @if($style->background_type == 'color')

                            <div
                                style="
                                width:40px;
                                height:40px;
                                background:{{ $style->background_color }};
                                border-radius:6px;">
                            </div>

                        @else

                            <img
                                src="{{ asset('storage/'.$style->background_image) }}"
                                class="h-12 rounded border">

                        @endif

                    </td>

                    <td class="px-4 py-3">

                        <div
                            style="
                            width:40px;
                            height:40px;
                            background:{{ $style->text_color }};
                            border-radius:6px;">
                        </div>

                    </td>

                    <td class="px-4 py-3">

                        @if($style->status)

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Active
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                Inactive
                            </span>

                        @endif

                    </td>

                    <td class="px-4 py-3">

                        <button
                            wire:click="edit({{ $style->id }})"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">

                            Edit

                        </button>

                        <button
                            wire:click="delete({{ $style->id }})"
                            onclick="return confirm('Delete this style?')"
                            class="bg-red-600 text-white px-3 py-1 rounded ml-2">

                            Delete

                        </button>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-4">
                        No Section Style Found
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $styles->links() }}
        </div>

    </div>

</div>  {{-- Care about people's approval and you will be their prisoner. --}}
</div>
