<div>
   <x-slot name="header">
    <h2 class="text-2xl font-bold">
        Career Manager
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">

@if(session()->has('success'))

<div class="mb-4 p-4 bg-green-100 text-green-700 rounded">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-xl shadow p-6">

<form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

<div class="grid md:grid-cols-2 gap-6">

<div>
<label>Job Title</label>

<input type="text"
wire:model.live="title"
class="w-full border rounded-lg px-4 py-2">
</div>

<div>
<label>Slug</label>

<input type="text"
wire:model="slug"
class="w-full border rounded-lg px-4 py-2">
</div>

<div>
<label>Experience</label>

<input type="text"
wire:model="experience"
placeholder="1-3 Years"
class="w-full border rounded-lg px-4 py-2">
</div>

<div>
<label>Location</label>

<input type="text"
wire:model="location"
placeholder="Remote / Office"
class="w-full border rounded-lg px-4 py-2">
</div>

<div>
<label>Vacancy</label>

<input type="number"
wire:model="vacancy"
class="w-full border rounded-lg px-4 py-2">
</div>

<div>
<label>Sort Order</label>

<input type="number"
wire:model="sort_order"
class="w-full border rounded-lg px-4 py-2">
</div>

<div>
<label>Status</label>

<select wire:model="status"
class="w-full border rounded-lg px-4 py-2">

<option value="1">Active</option>
<option value="0">Inactive</option>

</select>

</div>

</div>

<div class="mt-4">

<label>Description</label>

<textarea
wire:model="description"
rows="5"
class="w-full border rounded-lg px-4 py-2">
</textarea>

</div>

<div class="mt-5">

<button
type="submit"
class="bg-blue-600 text-white px-6 py-2 rounded">

{{ $isEdit ? 'Update Career' : 'Add Career' }}

</button>

@if($isEdit)

<button
type="button"
wire:click="resetForm"
class="bg-gray-600 text-white px-6 py-2 rounded ml-2">

Cancel

</button>

@endif

</div>

</form>

</div>

<div class="mt-8 flex justify-between">

<h3 class="text-xl font-semibold">
Career List
</h3>

<input
type="text"
wire:model.live.debounce.300ms="search"
placeholder="Search Job..."
class="border rounded-lg px-4 py-2">

</div>

<div class="bg-white rounded-xl shadow mt-4 overflow-hidden">

<table class="min-w-full">

<thead>

<tr>

<th class="px-4 py-3">Title</th>
<th class="px-4 py-3">Experience</th>
<th class="px-4 py-3">Location</th>
<th class="px-4 py-3">Status</th>
<th class="px-4 py-3">Action</th>

</tr>

</thead>

<tbody>

@forelse($careers as $career)

<tr>

<td class="px-4 py-3">
{{ $career->title }}
</td>

<td class="px-4 py-3">
{{ $career->experience }}
</td>

<td class="px-4 py-3">
{{ $career->location }}
</td>

<td class="px-4 py-3">

@if($career->status)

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
wire:click="edit({{ $career->id }})"
class="bg-yellow-500 text-white px-3 py-1 rounded">

Edit

</button>

<button
wire:click="delete({{ $career->id }})"
class="bg-red-600 text-white px-3 py-1 rounded">

Delete

</button>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center py-4">
No Career Found
</td>

</tr>

@endforelse

</tbody>

</table>

<div class="p-4">

{{ $careers->links() }}

</div>

</div>

</div> {{-- If you look to others for fulfillment, you will never truly be fulfilled. --}}
</div>
