@php
    $label = 'block text-xs font-bold text-navy uppercase tracking-wider mb-1.5';
    $input = 'w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy font-semibold';
    $picked = session()->hasOldInput('days') ? old('interests', []) : ['beaches', 'adrenaline'];
@endphp
<section id="custom-tour" class="py-20 bg-navy text-white relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/5 blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-aussiered/15 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-5">
            <span class="inline-block px-3.5 py-1 rounded-full bg-aussiered/20 border border-aussiered/40 text-red-200 text-xs font-bold uppercase tracking-wider mb-4">Custom Tour Builder</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4 leading-tight">Want Bali Your Way?</h2>
            <p class="text-slate-200 leading-relaxed mb-6">Tell us how many days, who you’re travelling with, and what you love. Our local Bali team will put together a free, no-obligation itinerary and fixed AUD quote within hours.</p>
            <ul class="space-y-3 text-sm text-slate-100">
                @foreach (['100% private car & driver — no strangers on board', 'Free itinerary tweaks until it’s spot on', 'Direct WhatsApp chat with our friendly coordinators'] as $point)
                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-aussiered"></i><span>{{ $point }}</span></li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-7">
            <form method="POST" action="{{ route('custom-tour.store') }}" class="bg-white text-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                    <div>
                        <label for="tourDays" class="{{ $label }}">How many days?</label>
                        <input type="number" id="tourDays" name="days" min="1" max="21" value="{{ old('days', 5) }}" required class="{{ $input }}">
                        <x-field-error name="days" bag="tour" />
                    </div>
                    <div>
                        <label for="tourTravellers" class="{{ $label }}">Travellers</label>
                        <input type="number" id="tourTravellers" name="travellers" min="1" max="30" value="{{ old('travellers', 2) }}" required class="{{ $input }}">
                        <x-field-error name="travellers" bag="tour" />
                    </div>
                    <div>
                        <label for="arrivalDate" class="{{ $label }}">Arrival Date</label>
                        <input type="date" id="arrivalDate" name="arrival_date" min="{{ today()->toDateString() }}" value="{{ old('arrival_date') }}" required class="{{ $input }}">
                        <x-field-error name="arrival_date" bag="tour" />
                    </div>
                </div>

                <fieldset class="mb-6">
                    <legend class="{{ $label }}">What are you keen on? (Select all that apply)</legend>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach ($site['interests'] as $key => $interest)
                            <label class="cursor-pointer relative">
                                <input type="checkbox" name="interests[]" value="{{ $key }}" class="peer sr-only" @checked(in_array($key, $picked))>
                                <span class="block px-3 py-3 rounded-xl border border-slate-300 text-center text-xs font-semibold text-slate-600 peer-checked:border-navy peer-checked:bg-navy peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-aussiered transition-all">{{ $interest['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-field-error name="interests.*" bag="tour" />
                </fieldset>

                <button type="submit" class="w-full bg-aussiered hover:bg-aussiered-hover text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2 text-base">
                    <i class="fa-solid fa-paper-plane"></i><span>Get Free Itinerary &amp; Quote</span>
                </button>

                @if (session('quote'))
                    <div id="tourResult" class="mt-5 p-4 rounded-2xl bg-softbg border border-navy/15 flex items-start gap-3" role="status">
                        <div class="w-8 h-8 rounded-full bg-green-700 text-white flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check"></i></div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-navy text-sm">Ripper! Your WhatsApp inquiry is ready:</h3>
                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">{{ session('quote')['message'] }}</p>
                            <a href="{{ session('quote')['link'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 mt-3 bg-green-700 hover:bg-green-800 text-white text-sm font-bold px-5 py-3 rounded-full transition-colors">
                                <i class="fa-brands fa-whatsapp"></i> Send to WhatsApp Now
                            </a>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>
</section>
