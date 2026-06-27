<div>
   <div>

@if(session()->has('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="row justify-content-center mt-4">

<div class="col-lg-8">

<div class="form-box">

<form wire:submit.prevent="submitApplication">

<div class="row">

<div class="col-md-6 mb-3">

<input
type="text"
wire:model="name"
class="form-control"
placeholder="Full Name">

@error('name')
<span class="text-danger">
{{ $message }}
</span>
@enderror

</div>

<div class="col-md-6 mb-3">

<input
type="email"
wire:model="email"
class="form-control"
placeholder="Email">

</div>

<div class="col-md-6 mb-3">

<input
type="text"
wire:model="phone"
class="form-control"
placeholder="Phone Number">

</div>

<div class="col-md-6 mb-3">

<input
type="text"
wire:model="position"
class="form-control"
placeholder="Position Applied For">

</div>

<div class="col-md-12 mb-3">

<input
type="file"
wire:model="resume"
class="form-control">

<div wire:loading wire:target="resume">

Uploading Resume...

</div>

</div>

<div class="col-md-12 text-center">

<button
type="submit"
class="theme-btn">

Submit Application

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</div> {{-- In work, do what you enjoy. --}}
</div>
