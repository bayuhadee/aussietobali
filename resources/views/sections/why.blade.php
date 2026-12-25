<section id="about" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-12 items-center">
        <div class="relative">
            <img src="{{ $site['why_image'] }}" alt="Kelingking Beach cliffs on Nusa Penida, Bali" loading="lazy" class="rounded-3xl shadow-2xl w-full object-cover h-[420px] bg-navy">
            <div class="absolute -bottom-6 right-4 sm:right-6 bg-white p-5 rounded-2xl shadow-xl border border-slate-100 max-w-[220px]">
                <div class="flex items-center gap-2 text-navy font-extrabold text-2xl"><span>100%</span><i class="fa-solid fa-shield-heart text-aussiered"></i></div>
                <p class="text-xs text-slate-600 mt-1 font-medium">Licensed drivers, insured vehicles &amp; zero surprise charges.</p>
            </div>
        </div>

        <div>
            <span class="text-aussiered font-bold text-xs uppercase tracking-widest">Better Than Ride-Hailing Apps</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2 mb-5">Why Travel with AussieToBali?</h2>
            <p class="text-slate-600 leading-relaxed mb-8">Relying on random ride-hailing apps can mean long waits, surge pricing, and drivers who don't know the area. With AussieToBali, you get a dedicated mate behind the wheel.</p>
            <div class="space-y-5">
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
