@php
    $draft = app()->environment('local');
    $reviews = array_filter($site['reviews'], fn (array $review) => $review['verified']);
    $primary = 'inline-flex items-center justify-center bg-leaf hover:bg-leaf-dark text-white font-semibold rounded-full transition-colors';
    $outline = 'border-2 border-leaf text-leaf hover:bg-leaf hover:text-white';
    $heading = 'font-display text-3xl sm:text-4xl text-charcoal text-balance';
    $input = 'w-full px-4 py-3 rounded-xl border border-stone-400 bg-white text-base text-charcoal focus:outline-none focus:ring-2 focus:ring-leaf/40 focus:border-leaf';
    $label = 'block text-sm font-semibold text-charcoal mb-1.5';
@endphp
<x-layout :title="$page['seo']['title']" :description="$page['seo']['description']" path="home-new" noindex>
    @include('home-new.header')
    <main class="text-charcoal">
        <section class="relative isolate overflow-hidden bg-leaf-dark">
            <img src="{{ $page['hero_image'] }}" alt="Golden light over rice terraces in Tegallalang, Bali" fetchpriority="high" class="absolute inset-0 -z-20 w-full h-full object-cover brightness-125">
            <div class="absolute inset-0 -z-10 bg-linear-to-t sm:bg-linear-to-r from-leaf-dark/90 via-leaf-dark/60 to-leaf-dark/45 sm:to-transparent"></div>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 sm:pt-36 pb-16 sm:pb-32 text-white">
                <div class="max-w-xl">
                    <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl leading-[1.05] mb-5">Discover Bali Your Way</h1>
                    <p class="text-xl sm:text-2xl leading-snug mb-4">Private Bali Tours, Airport Transfers &amp; Local Experiences.</p>
                    <p class="text-base sm:text-lg text-white/90 leading-relaxed mb-8">Make the most of your Bali holiday with personalised tours and comfortable private transportation, arranged by your local Bali travel partner.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="#tours" class="inline-flex items-center justify-center bg-white text-leaf-dark hover:bg-sand font-semibold rounded-full px-7 py-4 transition-colors">Explore Our Tours</a>
                        <x-wa-button class="border-2 border-white text-white hover:bg-white hover:text-leaf-dark px-7 py-3.5">Book via WhatsApp</x-wa-button>
                    </div>
                </div>
            </div>
        </section>

        <section id="why" class="py-16 sm:py-24 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <h2 class="{{ $heading }} mb-10">Your Local Bali Travel Partner</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach ($page['features'] as $feature)
                        <div class="bg-sand rounded-2xl p-6">
                            <i class="fa-solid {{ $feature['icon'] }} text-2xl text-leaf" aria-hidden="true"></i>
                            <h3 class="font-semibold text-lg mt-4 mb-1.5">{{ $feature['title'] }}</h3>
                            <p class="text-stone-700 leading-relaxed">{{ $feature['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="tours" class="py-16 sm:py-24 bg-sand">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <h2 class="{{ $heading }} mb-3">Explore Our Most Popular Bali Tours</h2>
                <p class="text-stone-700 leading-relaxed max-w-2xl mb-10">Prices shown are starting prices. We confirm your total, and whether it’s per person or per vehicle, before you book.</p>
                <div class="grid md:grid-cols-2 gap-5 sm:gap-6">
                    @foreach ($page['tours'] as $tour)
                        @php($package = $tour['package'] ? $site['packages'][$tour['package']] : null)
                        <article class="bg-white rounded-2xl overflow-hidden flex flex-col">
                            <img src="{{ $tour['image'] }}" alt="{{ $tour['alt'] }}" loading="lazy" class="w-full aspect-[16/10] object-cover bg-leaf-dark">
                            <div class="p-6 flex flex-col flex-1">
                                <h3 class="font-display text-2xl mb-2">{{ $tour['title'] }}</h3>
                                <p class="text-stone-700 leading-relaxed mb-4">{{ $tour['text'] }}</p>
                                <ul class="space-y-1.5 mb-6" aria-label="Main highlights">
                                    @foreach ($tour['highlights'] as $highlight)
                                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-leaf text-sm mt-1.5" aria-hidden="true"></i><span>{{ $highlight }}</span></li>
                                    @endforeach
                                </ul>
                                <div class="mt-auto flex items-end justify-between gap-4 border-t border-stone-200 pt-4 mb-5">
                                    @if ($package)
                                        <p><span class="text-sm text-stone-600">From</span> <span class="text-2xl font-bold">AUD ${{ $package['price'] }}</span><span class="block text-sm text-stone-600">≈ {{ App\Support\Price::idr($package['price']) }}</span></p>
                                        <p class="text-sm font-semibold text-tide whitespace-nowrap"><i class="fa-regular fa-clock mr-1" aria-hidden="true"></i>{{ $package['duration'] }}</p>
                                    @else
                                        <p><span class="text-xl font-bold">Price on request</span><span class="block text-sm text-stone-600">Duration and stops planned with you</span></p>
                                    @endif
                                </div>
                                <div class="flex gap-3">
                                    @if ($package)
                                        <a href="{{ route('package', config("package_pages.{$tour['package']}.slug")) }}" aria-label="View details of {{ $tour['title'] }}" class="flex-1 inline-flex items-center justify-center font-semibold rounded-full transition-colors {{ $outline }} px-3 py-3 whitespace-nowrap">View Details</a>
                                        <x-wa-button :about="$tour['title']" class="flex-1 whitespace-nowrap bg-leaf hover:bg-leaf-dark text-white px-3 py-3">Book Now</x-wa-button>
                                    @else
                                        <x-wa-button :about="$tour['title']" class="flex-1 whitespace-nowrap bg-leaf hover:bg-leaf-dark text-white px-3 py-3">Ask for a Price</x-wa-button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <p class="mt-8 text-stone-700">Chasing something more active? <a href="{{ route('service', 'bali-activities') }}" class="font-semibold text-leaf underline underline-offset-4 hover:no-underline">See ATV rides, sunrise jeeps and more</a></p>
            </div>
        </section>

        <section id="airport" class="py-16 sm:py-24 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <img src="{{ $page['airport_image'] }}" alt="Balinese gate at Ngurah Rai International Airport" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-2xl bg-leaf-dark">
                <div>
                    <h2 class="{{ $heading }} mb-4">Arrive in Bali Without the Hassle</h2>
                    <p class="text-lg text-stone-700 leading-relaxed mb-6">Start your Bali holiday with a convenient private airport transfer. Arrange your pickup in advance and travel comfortably to your accommodation.</p>
                    <ul class="grid sm:grid-cols-2 gap-x-6 gap-y-2.5 mb-6">
                        @foreach ($page['airport'] as $item)
                            <li class="flex items-start gap-2.5"><i class="fa-solid fa-check text-leaf mt-1" aria-hidden="true"></i><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                    <p class="mb-6">From <span class="text-2xl font-bold">AUD ${{ $site['packages']['airport']['price'] }}</span> <span class="text-stone-600">≈ {{ App\Support\Price::idr($site['packages']['airport']['price']) }}</span></p>
                    <x-wa-button about="Airport Transfer" class="bg-leaf hover:bg-leaf-dark text-white px-7 py-4">Book Airport Transfer</x-wa-button>
                </div>
            </div>
        </section>

        <section id="plan" class="py-16 sm:py-24 bg-leaf-dark">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-5 text-white">
                    <h2 class="font-display text-3xl sm:text-4xl text-balance mb-4">Your Bali Holiday, Your Way</h2>
                    <p class="text-lg text-white/90 leading-relaxed mb-8">Have something special in mind? Let us help arrange a personalised Bali itinerary based on your interests, travel dates, and group size.</p>
                    <img src="{{ $page['plan_image'] }}" alt="Volcano rising above morning cloud in Bali" loading="lazy" class="hidden lg:block w-full aspect-[4/3] object-cover rounded-2xl">
                </div>
                <form method="POST" action="{{ route('trip-enquiry.store') }}" class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 grid sm:grid-cols-2 gap-5">
                    @csrf
                    <div>
                        <label for="travelDate" class="{{ $label }}">Travel date</label>
                        <input type="date" id="travelDate" name="travel_date" min="{{ today()->toDateString() }}" value="{{ old('travel_date') }}" required class="{{ $input }}">
                        <x-field-error name="travel_date" bag="trip" />
                    </div>
                    <div>
                        <label for="tripTravellers" class="{{ $label }}">Number of travellers</label>
                        <input type="number" id="tripTravellers" name="travellers" min="1" max="30" value="{{ old('travellers', 2) }}" required class="{{ $input }}">
                        <x-field-error name="travellers" bag="trip" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="accommodation" class="{{ $label }}">Accommodation location</label>
                        <input type="text" id="accommodation" name="accommodation" maxlength="120" value="{{ old('accommodation') }}" placeholder="Hotel name or area, e.g. Seminyak" required class="{{ $input }}">
                        <x-field-error name="accommodation" bag="trip" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="places" class="{{ $label }}">Places you want to visit <span class="font-normal text-stone-600">(optional)</span></label>
                        <input type="text" id="places" name="places" maxlength="300" value="{{ old('places') }}" placeholder="e.g. Ubud, Uluwatu, a waterfall" class="{{ $input }}">
                        <x-field-error name="places" bag="trip" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="tripRequests" class="{{ $label }}">Special requests <span class="font-normal text-stone-600">(optional)</span></label>
                        <textarea id="tripRequests" name="requests" rows="3" maxlength="500" placeholder="Child seat, birthday, slower pace…" class="{{ $input }}">{{ old('requests') }}</textarea>
                        <x-field-error name="requests" bag="trip" />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="{{ $primary }} w-full px-7 py-4">Plan My Bali Trip</button>
                        <p class="text-sm text-stone-600 mt-3 text-center">Opens WhatsApp with your details filled in. Nothing is sent until you press send.</p>
                    </div>
                </form>
            </div>
        </section>

        @if ($page['team'])
            <section id="team" class="py-16 sm:py-24 bg-white">
                <div class="max-w-6xl mx-auto px-4 sm:px-6">
                    <h2 class="{{ $heading }} mb-10">Travel with Locals Who Know Bali</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($page['team'] as $person)
                            <div>
                                <img src="{{ asset('images/'.$person['photo']) }}" alt="{{ $person['name'] }}, {{ $person['role'] }}" loading="lazy" class="w-full aspect-[4/5] object-cover rounded-2xl mb-4">
                                <h3 class="font-display text-2xl">{{ $person['name'] }}</h3>
                                <p class="text-leaf font-semibold">{{ $person['role'] }}</p>
                                <p class="text-sm text-stone-600 mb-2">Speaks {{ $person['languages'] }}</p>
                                <p class="text-stone-700 leading-relaxed">{{ $person['intro'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @elseif ($draft)
            @include('home-new.waiting', ['title' => 'Travel with Locals Who Know Bali', 'needs' => 'a photo, name, role, languages and short intro for each team member'])
        @endif

        @if ($page['vehicles'])
            <section id="vehicles" class="py-16 sm:py-24 bg-sand">
                <div class="max-w-6xl mx-auto px-4 sm:px-6">
                    <h2 class="{{ $heading }} mb-10">Comfortable Transportation for Your Bali Journey</h2>
                    <div class="grid sm:grid-cols-2 gap-6">
                        @foreach ($page['vehicles'] as $vehicle)
                            <div class="bg-white rounded-2xl overflow-hidden">
                                <img src="{{ asset('images/'.$vehicle['photo']) }}" alt="{{ $vehicle['type'] }}" loading="lazy" class="w-full aspect-[16/10] object-cover">
                                <div class="p-6">
                                    <h3 class="font-display text-2xl mb-2">{{ $vehicle['type'] }}</h3>
                                    <p class="text-stone-700">Up to {{ $vehicle['passengers'] }} passengers and {{ $vehicle['luggage'] }}</p>
                                    <p class="text-stone-700">{{ implode(', ', $vehicle['amenities']) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @elseif ($draft)
            @include('home-new.waiting', ['title' => 'Comfortable Transportation for Your Bali Journey', 'needs' => 'a photo, type, passenger and luggage capacity, and amenities for each vehicle'])
        @endif

        @if ($reviews)
            <section id="reviews" class="py-16 sm:py-24 bg-white">
                <div class="max-w-6xl mx-auto px-4 sm:px-6">
                    <h2 class="{{ $heading }} mb-10">Experiences Shared by Our Guests</h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach ($reviews as $review)
                            <figure class="bg-sand rounded-2xl p-6">
                                <blockquote class="text-stone-700 leading-relaxed mb-4">“{{ $review['text'] }}”</blockquote>
                                <figcaption class="font-semibold">{{ $review['name'] }}<span class="block text-sm font-normal text-stone-600">{{ $review['city'] }}</span></figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @elseif ($draft)
            @include('home-new.waiting', ['title' => 'Experiences Shared by Our Guests', 'needs' => 'genuine guest reviews, or your Google Business Profile link'])
        @endif

        <section id="how" class="py-16 sm:py-24 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <h2 class="{{ $heading }} mb-10">Booking Your Bali Experience Is Easy</h2>
                <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-8">
                    @foreach ($page['steps'] as $step)
                        <li class="border-t-2 border-leaf pt-4">
                            <span class="font-display text-3xl text-leaf" aria-hidden="true">{{ $loop->iteration }}</span>
                            <h3 class="font-semibold text-lg mt-1 mb-1.5">{{ $step['title'] }}</h3>
                            <p class="text-stone-700 leading-relaxed">{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="py-16 sm:py-24 bg-sand">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
                <h2 class="{{ $heading }} mb-4">Let’s Plan Your Bali Holiday</h2>
                <p class="text-lg text-stone-700 leading-relaxed mb-8">Whether you need a private driver, airport transfer, or a personalised Bali tour, our local team is ready to help.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <a href="#tours" class="inline-flex items-center justify-center font-semibold rounded-full transition-colors {{ $outline }} px-7 py-3.5">Explore Tours</a>
                    <x-wa-button class="bg-leaf hover:bg-leaf-dark text-white px-7 py-4">Chat with Us on WhatsApp</x-wa-button>
                </div>
            </div>
        </section>
    </main>
    @include('home-new.footer')
    <a href="{{ App\Support\WhatsApp::enquiry() }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" class="lg:hidden fixed bottom-4 right-4 z-40 w-14 h-14 rounded-full bg-leaf text-white shadow-lg ring-2 ring-white flex items-center justify-center"><i class="fa-brands fa-whatsapp text-3xl" aria-hidden="true"></i></a>
</x-layout>
