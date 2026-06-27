<div>
<x-slot name="header">
    <h2 class="text-2xl font-bold text-gray-800">
       Contact Form 
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">
 
              

    {{-- Search --}}
    <div class="mt-8 flex justify-between items-center">

        <h3 class="text-xl font-semibold">
            Form Detail
        </h3>

        <input
                        type="text"
                        class="form-control"
                        placeholder="Search Contact..."
                        wire:model.live="search">

    </div>

    {{-- Blog Table --}}
    <div class="bg-white shadow-md rounded-xl mt-4 overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left">ID</th>

                    <th class="px-6 py-3 text-left">Name</th>

                    <th class="px-6 py-3 text-left">Email</th>

                    <th class="px-6 py-3 text-left">Type</th>

                    <th class="px-6 py-3 text-left">Subject</th>
                    <th class="px-6 py-3 text-left">Message</th>

                    <th class="px-6 py-3 text-left">Created</th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                 @forelse($contacts as $contact)

                    <tr>

                        <td class="px-6 py-4">

                           {{ $contact->id }}

                        </td>

                        <td class="px-6 py-4 font-medium">
                           {{ $contact->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $contact->email }}
                        </td>

                        <td class="px-6 py-4">
 
                                    @if($contact->type == 'enquiry')
                                        <span class="badge bg-info">
                                            Enquiry
                                        </span>
                                    @else
                                        <span class="badge bg-primary">
                                            Contact
                                        </span>
                                    @endif
                                 
                        </td>
 <td class="px-6 py-4">
                            {{ $contact->subject }}
                        </td>
                         <td class="px-6 py-4">
                            {{ $contact->message }}
                        </td>
                       <td>
                           {{ $contact->created_at->format('d M Y') }}
                                </td>
                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-8 text-gray-500">

                            No Data Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="p-4">
            {{ $contacts->links() }}
        </div>

    </div>
 

 

 
</div>
</div>