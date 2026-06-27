<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
        Home Page Settings
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto px-4">

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-8">

        <!-- Banner Section -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold mb-6 border-b pb-3">
                Banner Section
            </h3>

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Banner Heading
                    </label>
                    <input type="text" wire:model="banner_heading"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Banner Text
                    </label>
                    <input type="text" wire:model="banner_text"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Banner Text Design One
                    </label>
                    <input type="text" wire:model="banner_design_one"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Banner Text Design Two
                    </label>
                    <input type="text" wire:model="banner_design_two"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Banner Text Design Three
                    </label>
                    <input type="text" wire:model="banner_design_three"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Arrow Button Content
                    </label>
                    <input type="text" wire:model="banner_arrow_content"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Arrow Button Link
                    </label>
                    <input type="text" wire:model="banner_arrow_link"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Button Content
                    </label>
                    <input type="text" wire:model="banner_button_content"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Button Image
                    </label>
                    <input type="file" wire:model="button_inside_image"
                        class="block w-full text-sm border rounded-lg">
                           @if(is_string($button_inside_image))
                  
                    
                        <img src="{{ asset('storage/'.$homeSetting->button_inside_image) }}"
                            class="h-24 rounded border mt-2">
                  
                  @else
                        <img src="{{ $button_inside_image->temporaryUrl() }}"
                            class="h-24 rounded border mt-2">
                    @endif

                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Banner Image
                    </label>
                    <input type="file" wire:model="banner_image"
                        class="block w-full text-sm border rounded-lg">
                        {{-- New uploaded preview --}}
                        
                  @if(is_string($banner_image))
                  
                    
                        <img src="{{ asset('storage/'.$homeSetting->banner_image) }}"
                            class="h-24 rounded border mt-2">
                  
                  @else
                        <img src="{{ $banner_image->temporaryUrl() }}"
                            class="h-24 rounded border mt-2">
                    @endif

                    {{-- Existing database image --}}
                  
                </div>

            </div>
        </div>

        <!-- About Us Section -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold mb-6 border-b pb-3">
                About Us Section
            </h3>

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium mb-2">
                        About Us Heading
                    </label>
                    <input type="text" wire:model="about_us_heading"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Bottom Content
                    </label>
                    <input type="text" wire:model="about_bottom_content"
                        class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Our Mission
                    </label>
                    <textarea rows="4"
                        wire:model="about_us_our_mission"
                        class="w-full rounded-lg border-gray-300"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Our Vision
                    </label>
                    <textarea rows="4"
                        wire:model="about_us_our_vision"
                        class="w-full rounded-lg border-gray-300"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        About Image 1
                    </label>
                    <input type="file" wire:model="about_image_1"
                        class="block w-full text-sm border rounded-lg">
                        @if(is_string($about_image_1))
                  
                    
                        <img src="{{ asset('storage/'.$homeSetting->about_image_1) }}"
                            class="h-24 rounded border mt-2">
                  
                  @else
                        <img src="{{ $about_image_1->temporaryUrl() }}"
                            class="h-24 rounded border mt-2">
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        About Image 2
                    </label>
                    <input type="file" wire:model="about_image_2"
                        class="block w-full text-sm border rounded-lg">
                         @if(is_string($about_image_2))
                  
                    
                        <img src="{{ asset('storage/'.$homeSetting->about_image_2) }}"
                            class="h-24 rounded border mt-2">
                  
                  @else
                        <img src="{{ $about_image_2->temporaryUrl() }}"
                            class="h-24 rounded border mt-2">
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Background Image
                    </label>
                    <input type="file" wire:model="about_background_image"
                        class="block w-full text-sm border rounded-lg">
                         @if(is_string($about_background_image))
                  
                    
                        <img src="{{ asset('storage/'.$homeSetting->about_background_image) }}"
                            class="h-24 rounded border mt-2">
                  
                  @else
                        <img src="{{ $about_background_image->temporaryUrl() }}"
                            class="h-24 rounded border mt-2">
                    @endif
                </div>

            </div>
        </div>

        <!-- Contact Section -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold mb-6 border-b pb-3">
                Get In Touch Section
            </h3>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Get In Touch Content
                </label>

                <textarea rows="5"
                    wire:model="get_in_touch_content"
                    class="w-full rounded-lg border-gray-300"></textarea>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button
                type="submit"
                class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Save Changes
            </button>
        </div>

    </form>

</div>