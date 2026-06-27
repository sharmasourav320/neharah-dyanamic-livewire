<div>
    {{-- Do your work, then step back. --}}
    <div>

    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            About Page
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

        @if(session()->has('success'))

            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>

        @endif

        <div class="bg-white rounded-xl shadow-md p-8">

            <form wire:submit.prevent="save">

                {{-- About Section --}}
                <div class="border-b pb-8 mb-8">

                    <h3 class="text-xl font-semibold mb-6">
                        About Section
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>

                            <label class="block mb-2 font-medium">
                                About Heading
                            </label>

                            <input
                                type="text"
                                wire:model="heading"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div>

                            <label class="block mb-2 font-medium">
                                Button Text
                            </label>

                            <input
                                type="text"
                                wire:model="button_text"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div class="md:col-span-2">

                            <label class="block mb-2 font-medium">
                                About Description
                            </label>

                            <textarea
                                wire:model="description"
                                rows="6"
                                class="w-full border rounded-lg px-4 py-2"></textarea>

                        </div>

                        <div>

                            <label class="block mb-2 font-medium">
                                Button Link
                            </label>

                            <input
                                type="text"
                                wire:model="button_link"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                    </div>

                </div>

                {{-- About Images --}}
                <div class="border-b pb-8 mb-8">

                    <h3 class="text-xl font-semibold mb-6">
                        About Images
                    </h3>

                    <div class="grid md:grid-cols-3 gap-6">

                        {{-- Image 1 --}}
                        <div>

                            <label class="block mb-2 font-medium">
                                Image One
                            </label>

                            <input
                                type="file"
                                wire:model="image_one"
                                class="w-full border rounded-lg p-2">

                            @if($image_one)

                                <div class="mt-3">

                                    @if(is_string($image_one))

                                        <img
                                            src="{{ asset('storage/'.$image_one) }}"
                                            class="h-32 rounded-lg border">

                                    @else

                                        <img
                                            src="{{ $image_one->temporaryUrl() }}"
                                            class="h-32 rounded-lg border">

                                    @endif

                                </div>

                            @endif

                        </div>

                        {{-- Image 2 --}}
                        <div>

                            <label class="block mb-2 font-medium">
                                Image Two
                            </label>

                            <input
                                type="file"
                                wire:model="image_two"
                                class="w-full border rounded-lg p-2">

                            @if($image_two)

                                <div class="mt-3">

                                    @if(is_string($image_two))

                                        <img
                                            src="{{ asset('storage/'.$image_two) }}"
                                            class="h-32 rounded-lg border">

                                    @else

                                        <img
                                            src="{{ $image_two->temporaryUrl() }}"
                                            class="h-32 rounded-lg border">

                                    @endif

                                </div>

                            @endif

                        </div>

                        {{-- Image 3 --}}
                        <div>

                            <label class="block mb-2 font-medium">
                                Image Three
                            </label>

                            <input
                                type="file"
                                wire:model="image_three"
                                class="w-full border rounded-lg p-2">

                            @if($image_three)

                                <div class="mt-3">

                                    @if(is_string($image_three))

                                        <img
                                            src="{{ asset('storage/'.$image_three) }}"
                                            class="h-32 rounded-lg border">

                                    @else

                                        <img
                                            src="{{ $image_three->temporaryUrl() }}"
                                            class="h-32 rounded-lg border">

                                    @endif

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

                {{-- Statistics --}}
                <div class="border-b pb-8 mb-8">

                    <h3 class="text-xl font-semibold mb-6">
                        Statistics Section
                    </h3>

                    <div class="grid md:grid-cols-5 gap-4">

                        <div>

                            <label class="block mb-2">
                                Conversion Rate
                            </label>

                            <input
                                type="text"
                                wire:model="conversion_rate"
                                placeholder="150%"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div>

                            <label class="block mb-2">
                                Saved Per Month
                            </label>

                            <input
                                type="text"
                                wire:model="saved_per_month"
                                placeholder="20M"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div>

                            <label class="block mb-2">
                                Projects Completed
                            </label>

                            <input
                                type="text"
                                wire:model="projects_completed"
                                placeholder="100+"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div>

                            <label class="block mb-2">
                                Satisfied Customers
                            </label>

                            <input
                                type="text"
                                wire:model="satisfied_customers"
                                placeholder="99%"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div>

                            <label class="block mb-2">
                                Revenue
                            </label>

                            <input
                                type="text"
                                wire:model="revenue"
                                placeholder="80K"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                    </div>

                </div>

                {{-- Why Choose Us --}}
                <div>

                    <h3 class="text-xl font-semibold mb-6">
                        Why Choose Us
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>

                            <label class="block mb-2 font-medium">
                                Heading
                            </label>

                            <input
                                type="text"
                                wire:model="why_choose_heading"
                                class="w-full border rounded-lg px-4 py-2">

                        </div>

                        <div>

                            <label class="block mb-2 font-medium">
                                Why Choose Us Image
                            </label>

                            <input
                                type="file"
                                wire:model="why_choose_image"
                                class="w-full border rounded-lg p-2">

                            @if($why_choose_image)

                                <div class="mt-3">

                                    @if(is_string($why_choose_image))

                                        <img
                                            src="{{ asset('storage/'.$why_choose_image) }}"
                                            class="h-32 rounded-lg border">

                                    @else

                                        <img
                                            src="{{ $why_choose_image->temporaryUrl() }}"
                                            class="h-32 rounded-lg border">

                                    @endif

                                </div>

                            @endif

                        </div>

                        <div class="md:col-span-2">

                            <label class="block mb-2 font-medium">
                                Description
                            </label>

                            <textarea
                                wire:model="why_choose_description"
                                rows="6"
                                class="w-full border rounded-lg px-4 py-2"></textarea>

                        </div>

                    </div>

                </div>

                {{-- Submit --}}
                <div class="mt-8">

                    <button
                        type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">

                        Save About Page

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
</div>
