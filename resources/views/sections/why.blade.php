<section id="about" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-12 items-center">
        <div class="relative">
            <img src="{{ $site['why_image'] }}" alt="Kelingking Beach cliffs on Nusa Penida, Bali" loading="lazy" class="rounded-3xl shadow-2xl w-full object-cover h-[420px] lg:h-[560px] bg-navy">
            <div class="absolute -bottom-6 right-4 sm:right-6 bg-white p-5 rounded-2xl shadow-xl border border-slate-100 max-w-[220px]">
                <div class="flex items-center gap-2 text-navy font-extrabold text-2xl"><span>100%</span><i class="fa-solid fa-shield-heart text-aussiered"></i></div>
                <p class="text-xs text-slate-600 mt-1 font-medium">Licensed drivers, insured vehicles &amp; zero surprise charges.</p>
            </div>
        </div>

        <div>
            <span class="text-aussiered font-bold text-xs uppercase tracking-widest">Why Travel with AussieToBali</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2 mb-5">Explore Bali with a Trusted Local Team</h2>
            <p class="text-lg text-slate-600 leading-relaxed mb-8">Private tours, airport transfers, and unforgettable Bali experiences — personally arranged by your local Bali travel partner.</p>
            <div class="grid sm:grid-cols-2 gap-x-6 gap-y-6">
                @foreach ($site['reasons'] as $reason)
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-softbg text-navy flex items-center justify-center shrink-0"><i class="fa-solid {{ $reason['icon'] }} text-lg"></i></div>
                        <div>
                            <h3 class="font-bold text-navy">{{ $reason['title'] }}</h3>
                            <p class="text-sm text-slate-600">{{ $reason['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
