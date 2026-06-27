<div>
    <x-slot name="header">
    <h2>Career Applications</h2>
</x-slot>

<div class="mt-8 flex justify-between">

    
    <input
        type="text"
        wire:model.live.debounce.300ms="search"
        placeholder="Search Applicant..."
        class="border rounded-lg px-4 py-2">

</div>

<div class="bg-white rounded-xl shadow mt-4 overflow-hidden">

    <table class="min-w-full">

        <thead>

            <tr>

                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Position</th>
                <th class="px-4 py-3">Resume</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Action</th>

            </tr>

        </thead>

        <tbody>

            @forelse($applications as $application)

            <tr>

                <td class="px-4 py-3">
                    {{ $application->name }}
                </td>

                <td class="px-4 py-3">
                    {{ $application->email }}
                </td>

                <td class="px-4 py-3">
                    {{ $application->phone }}
                </td>

                <td class="px-4 py-3">
                    {{ $application->position }}
                </td>

                <td class="px-4 py-3">

                    <a
                        href="{{ asset('storage/'.$application->resume) }}"
                        target="_blank"
                        class="bg-blue-600 text-white px-3 py-1 rounded">

                        View Resume

                    </a>

                </td>

                <td class="px-4 py-3">
                    {{ $application->created_at->format('d M Y') }}
                </td>

                <td class="px-4 py-3">

                    <button
                        wire:click="delete({{ $application->id }})"
                        wire:confirm="Are you sure want to delete this application?"
                        class="bg-red-600 text-white px-3 py-1 rounded">

                        Delete

                    </button>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7" class="text-center py-4">
                    No Applications Found
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    <div class="p-4">

        {{ $applications->links() }}

    </div>

</div>
</div>
