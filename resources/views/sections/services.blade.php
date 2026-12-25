<section id="services" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-aussiered font-bold text-xs uppercase tracking-widest">What We Do Best</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2 mb-4">Our Core Services</h2>
            <p class="text-slate-600">From touchdown at Ngurah Rai Airport to adrenaline-packed jungle days, we sort everything out so you can just relax and enjoy Bali.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($site['services'] as $service)
                <article id="{{ $service['id'] }}" class="group relative bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-lg hover:shadow-xl transition-all duration-300 flex flex-col scroll-mt-28">
                    <div class="relative h-56 overflow-hidden bg-navy">
                        <img src="{{ $service['image'] }}" alt="{{ $service['alt'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-4 left-4 {{ $service['badge_class'] }} text-white text-xs font-bold px-3 py-1 rounded-full">{{ $service['badge'] }}</span>
                    </div>
                    <div class="p-7 flex-1 flex flex-col">
                        <div class="w-12 h-12 rounded-2xl bg-softbg text-aussiered flex items-center justify-center mb-4">
                            <i class="fa-solid {{ $service['icon'] }} text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-navy mb-2">{{ $service['title'] }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6 flex-1">{{ $service['text'] }}</p>
                        <a href="{{ route('service', $service['page']) }}" class="inline-flex items-center gap-2 font-bold text-navy group-hover:text-aussiered transition-colors text-sm after:absolute after:inset-0">{{ $service['cta'] }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
