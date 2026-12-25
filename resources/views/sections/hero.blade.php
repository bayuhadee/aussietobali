<section id="home" class="relative min-h-[85vh] flex items-center overflow-hidden bg-navy">
    <img src="{{ $site['hero_image'] }}" alt="Bali temple by the water" fetchpriority="high"
         class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="hero-overlay absolute inset-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-white text-xs sm:text-sm font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-aussiered motion-safe:animate-pulse"></span>
                Aussie-Friendly Bali Tour Specialists
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight mb-6">
                G’day! Your Ultimate Bali Adventure Starts Here.
            </h1>
            <p class="text-base sm:text-lg lg:text-xl text-slate-100 leading-relaxed mb-8">
                Tailor-made tours, thrilling activities, and reliable private drivers made specially for Aussie travellers. <span class="font-semibold text-white">No hidden fees, just good vibes.</span>
            </p>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#custom-tour" class="inline-flex items-center justify-center gap-2 bg-aussiered hover:bg-aussiered-hover text-white font-bold px-8 py-4 rounded-full shadow-xl hover:shadow-2xl transition-all hover:-translate-y-0.5 text-center">
                    <i class="fa-solid fa-compass"></i><span>Plan My Custom Tour</span>
                </a>
                <x-book-button package="airport" class="inline-flex items-center justify-center gap-2 bg-transparent hover:bg-white hover:text-navy text-white border-2 border-white font-bold px-8 py-4 rounded-full transition-all text-center">
                    <i class="fa-solid fa-plane-arrival"></i><span>Book Airport Pickup</span>
                </x-book-button>
            </div>

            @if ($guestCount)
                <div class="mt-8 flex flex-wrap items-center gap-3 text-white/90 text-sm">
                    <x-stars />
                    <span class="font-medium">Trusted by <strong>{{ $guestCount['number'] }}</strong> happy Aussies from {{ $guestCount['cities'] }}</span>
                    @unless ($guestCount['verified'])<x-sample-tag />@endunless
                </div>
            @endif
        </div>
    </div>
</section>
