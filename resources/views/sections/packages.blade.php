<section id="packages" class="py-20 bg-softbg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-aussiered font-bold text-xs uppercase tracking-widest">Aussie Favourites</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2">{{ $heading ?? 'Popular Activities & Packages' }}</h2>
            </div>
            <p class="text-slate-600 text-sm max-w-md">Transparent pricing in AUD, with approximate IDR prices. Private hotel pickup &amp; drop-off included from Kuta, Legian, Seminyak, Canggu, Nusa Dua &amp; Ubud.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 {{ $columns ?? 'lg:grid-cols-4' }} gap-6">
            @foreach ($cards as $key => $package)
                <article class="relative group bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-all flex flex-col border border-slate-100">
                    <div class="relative h-48 overflow-hidden bg-navy">
                        <img src="{{ $package['image'] }}" alt="{{ $package['alt'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute bottom-3 left-3 bg-white/95 text-navy text-xs font-extrabold px-3 py-1 rounded-full shadow-sm">
                            <i class="fa-regular fa-clock mr-1 text-aussiered"></i> {{ $package['duration'] }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-navy mb-2"><a href="{{ route('package', config("package_pages.{$key}.slug")) }}" class="group-hover:text-aussiered transition-colors after:absolute after:inset-0">{{ $package['name'] }}</a></h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-3 flex-1">{{ $package['description'] }}</p>
                        <p class="text-sm font-bold text-navy mb-4" aria-hidden="true">See photos &amp; itinerary <i class="fa-solid fa-arrow-right"></i></p>
                        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                            <div>
                                <span class="text-xs text-slate-500 font-semibold block">From</span>
                                <span class="text-xl font-extrabold text-navy">AUD ${{ $package['price'] }}</span>
                                <span class="block text-xs font-semibold text-slate-600 whitespace-nowrap">≈ {{ App\Support\Price::idr($package['price']) }}</span>
                            </div>
                            <x-book-button :package="$key" aria-label="Book {{ $package['name'] }}" class="relative z-10 bg-aussiered hover:bg-aussiered-hover text-white text-xs font-bold px-4 py-3 rounded-full shadow-sm transition-colors">Book Now</x-book-button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
