<div>

    @if(session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6">

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="block mb-2 font-medium">
                        Service
                    </label>

                    <select
                        wire:model="service_id"
                        class="w-full border rounded px-4 py-2">

                        <option value="">
                            Select Service
                        </option>

                        @foreach($services as $service)

                            <option value="{{ $service->id }}">
                                {{ $service->title }}
                            </option>

                        @endforeach

                    </select>

                    @error('service_id')
                        <div class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Sort Order
                    </label>

                    <input
                        type="number"
                        wire:model="sort_order"
                        class="w-full border rounded px-4 py-2">
                </div>

                <div class="md:col-span-2">

                    <label class="block mb-2 font-medium">
                        Question
                    </label>

                    <input
                        type="text"
                        wire:model="question"
                        class="w-full border rounded px-4 py-2">

                    @error('question')
                        <div class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="md:col-span-2">

                    <label class="block mb-2 font-medium">
                        Answer
                    </label>

                    <textarea
                        wire:model="answer"
                        rows="6"
                        class="w-full border rounded px-4 py-2"></textarea>

                    @error('answer')
                        <div class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div>

                    <label class="block mb-2 font-medium">
                        Status
                    </label>

                    <select
                        wire:model="status"
                        class="w-full border rounded px-4 py-2">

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
                    class="bg-blue-600 text-white px-6 py-2 rounded">

                    {{ $isEdit ? 'Update FAQ' : 'Add FAQ' }}

                </button>

                @if($isEdit)

                    <button
                        type="button"
                        wire:click="resetForm"
                        class="bg-gray-500 text-white px-6 py-2 rounded ml-2">

                        Cancel

                    </button>

                @endif

            </div>

        </form>

    </div>

    <div class="mt-8 flex justify-between">

        <h3 class="text-xl font-semibold">
            FAQ List
        </h3>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search FAQ..."
            class="border rounded px-4 py-2 w-72">

    </div>

    <div class="bg-white rounded-xl shadow mt-4 overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">
                        Service
                    </th>

                    <th class="px-6 py-3 text-left">
                        Question
                    </th>

                    <th class="px-6 py-3 text-left">
                        Status
                    </th>

                    <th class="px-6 py-3 text-left">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($faqs as $faq)

                    <tr class="border-t">

                        <td class="px-6 py-4">
                            {{ $faq->service->title }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $faq->question }}
                        </td>

                        <td class="px-6 py-4">

                            @if($faq->status)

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
                                    wire:click="edit({{ $faq->id }})"
                                    class="bg-yellow-500 text-white w-10 h-10 rounded flex items-center justify-center">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <button
                                    wire:click="delete({{ $faq->id }})"
                                    class="bg-red-600 text-white w-10 h-10 rounded flex items-center justify-center">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-8">

                            No FAQs Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $faqs->links() }}
        </div>

    </div>

</div>