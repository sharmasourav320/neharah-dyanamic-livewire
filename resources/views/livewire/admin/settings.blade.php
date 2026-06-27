<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Settings
    </h2>
</x-slot>

<div class="max-w-5xl mx-auto">

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-8">

        <form wire:submit.prevent="save" class="space-y-6">

            <!-- Website Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Website Name
                </label>

                <input
                    type="text"
                    wire:model="website_name"
                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
      <div class="mt-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Website Logo
    </label>

    <input
        type="file"
        wire:model="website_logo"
        accept="image/*"
        class="block w-full text-sm border border-gray-300 rounded-lg cursor-pointer bg-gray-50">

    <div wire:loading wire:target="website_logo"
         class="text-blue-600 text-sm mt-2">
        Uploading...
    </div>
<div class="bg-black">
    @if(is_string($website_logo))
            {{-- Saved Logo From Database --}}
            <img
                src="{{ asset('storage/'.$website_logo) }}"
                class="h-24 rounded border"
                alt="Website Logo">
        @else
            {{-- New Uploaded Logo Preview --}}
            <img
                src="{{ $website_logo->temporaryUrl() }}"
                class="h-24 rounded border"
                alt="Logo Preview">
        @endif
</div>
    @error('website_logo')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror
</div>
           <div class="mt-6">

    <label class="block text-sm font-medium text-gray-700 mb-2">
        Footer Logo
    </label>

    <input
        type="file"
        wire:model="footer_logo"
        accept="image/*"
        class="block w-full text-sm border border-gray-300 rounded-lg cursor-pointer bg-gray-50">

    @if($footer_logo)

        @if(is_string($footer_logo))

            <img
                src="{{ asset('storage/'.$footer_logo) }}"
                class="h-24 mt-3 rounded border">

        @else

            <img
                src="{{ $footer_logo->temporaryUrl() }}"
                class="h-24 mt-3 rounded border">

        @endif

    @endif

</div>
<div>

    <label class="block text-sm font-medium text-gray-700 mb-2">
        Google Analytics / GTM Code
    </label>

    <textarea
        wire:model="google_tag"
        rows="8"
        placeholder="Paste Google Analytics or GTM Script Here"
        class="w-full rounded-lg border-gray-300">
    </textarea>

</div>

            <!-- Colors -->
            <div class="grid md:grid-cols-3 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Header Color
                    </label>

                    <input
                        type="color"
                        wire:model="header_color"
                        class="w-20 h-12 border rounded cursor-pointer">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Footer Color
                    </label>

                    <input
                        type="color"
                        wire:model="footer_color"
                        class="w-20 h-12 border rounded cursor-pointer">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Button Color
                    </label>

                    <input
                        type="color"
                        wire:model="button_color"
                        class="w-20 h-12 border rounded cursor-pointer">
                </div>

            </div>

            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Contact Information
                </h3>

                <div class="grid md:grid-cols-2 gap-6">

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone
                        </label>

                        <input
                            type="text"
                            wire:model="phone"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>

                        <input
                            type="email"
                            wire:model="email"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>
                <!-- Website Logo -->
          

                <!-- Address -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Address
                    </label>

                    <textarea
                        wire:model="address"
                        rows="4"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4">
                <button
                    type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">

                    Update

                </button>
            </div>

        </form>

    </div>

</div>