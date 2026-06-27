<div>
 @if(session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form wire:submit.prevent="submit">

    <div class="mb-3">
        <label class="form-label">Name *</label>

        <input type="text"
               wire:model.defer="name"
               class="form-control"
               placeholder="Enter Your Name">

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email *</label>

        <input type="email"
               wire:model.defer="email"
               class="form-control"
               placeholder="Enter Your Email">

        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
 
   
    <div class="mb-3">
        <label class="form-label">Subject *</label>

        <input type="text"
               wire:model.defer="subject"
               class="form-control"
               placeholder="Enter Subject">

        @error('subject')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Message *</label>

        <textarea wire:model.defer="message"
                  rows="5"
                  class="form-control"
                  placeholder="Tell us about your project"></textarea>

        @error('message')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="modal-footer border-0 px-0">

        <button type="submit" class="submit-btn">

            <span wire:loading.remove>
                Submit Enquiry
                <i class="fas fa-arrow-right"></i>
            </span>

            <span wire:loading>
                Sending...
            </span>

        </button>

    </div>

</form> {{-- Nothing in the world is as soft and yielding as water. --}}
</div>
