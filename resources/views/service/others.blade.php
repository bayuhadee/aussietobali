<section class="py-20 bg-softbg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mb-10">More ways to see Bali</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($others as $otherSlug => $other)
                <a href="{{ route('service', $otherSlug) }}" class="group bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-shadow grid sm:grid-cols-5">
                    <img src="{{ str_replace('w=1600', 'w=600', $other['image']) }}" alt="{{ $other['alt'] }}" loading="lazy" class="w-full h-48 sm:h-full object-cover sm:col-span-2">
                    <span class="p-6 sm:col-span-3">
                        <span class="block text-xl font-bold text-navy group-hover:text-aussiered transition-colors mb-2">{{ $other['name'] }} <i class="fa-solid fa-arrow-right text-base"></i></span>
                        <span class="block text-slate-600 leading-relaxed">{{ $other['intro'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
