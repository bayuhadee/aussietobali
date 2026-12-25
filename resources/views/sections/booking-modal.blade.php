@php
    $label = 'block text-xs font-bold text-navy uppercase tracking-wider mb-1';
    $input = 'w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy text-base';
    $failed = $errors->booking->any();
@endphp
<dialog id="bookingModal" aria-labelledby="modalTitle" @if ($failed) data-reopen="{{ old('package') }}" @endif
        class="m-auto bg-white rounded-3xl max-w-md w-[calc(100%-2rem)] p-6 sm:p-8 shadow-2xl text-slate-800 backdrop:bg-navy-dark/70">
    <form method="POST" action="{{ route('booking.store') }}" class="space-y-4">
        @csrf
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-aussiered">Quick Booking Request</span>
                <p id="modalTitle" class="text-2xl font-extrabold text-navy mt-1">Custom Bali Trip</p>
                <p id="modalPrice" class="text-sm font-semibold text-slate-500 mt-0.5"></p>
            </div>
            <button type="button" data-close aria-label="Close" class="shrink-0 w-11 h-11 rounded-full bg-softbg text-slate-600 hover:bg-aussiered hover:text-white flex items-center justify-center transition-colors"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <input type="hidden" name="package" id="bookingPackage" value="{{ old('package', 'custom') }}">
        <x-field-error name="package" bag="booking" />
        <div>
            <label for="bookingName" class="{{ $label }}">Your Name</label>
            <input type="text" id="bookingName" name="name" value="{{ old('name') }}" maxlength="80" autocomplete="name" placeholder="e.g. Sarah Mitchell" required class="{{ $input }}">
            <x-field-error name="name" bag="booking" />
        </div>
        <div class="grid grid-cols-1 min-[400px]:grid-cols-2 gap-3">
            <div>
                <label for="bookingDate" class="{{ $label }}">Preferred Date</label>
                <input type="date" id="bookingDate" name="date" min="{{ today()->toDateString() }}" value="{{ old('date') }}" required class="{{ $input }}">
                <x-field-error name="date" bag="booking" />
            </div>
            <div>
                <label for="bookingGuests" class="{{ $label }}">People</label>
                <input type="number" id="bookingGuests" name="guests" min="1" max="20" value="{{ old('guests', 2) }}" required class="{{ $input }}">
                <x-field-error name="guests" bag="booking" />
            </div>
        </div>
        <button type="submit" class="w-full bg-aussiered hover:bg-aussiered-hover text-white font-bold py-3.5 rounded-xl shadow-md flex items-center justify-center gap-2 transition-colors">
            <i class="fa-brands fa-whatsapp text-lg"></i><span>Confirm via WhatsApp</span>
        </button>
    </form>
</dialog>
