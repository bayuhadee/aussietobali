<section class="py-20 bg-navy text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">{{ $page['times_heading'] }}</h2>
            <p class="text-slate-200 leading-relaxed mb-8 max-w-xl">{{ $page['times_text'] }}</p>
            <x-book-button :package="$page['book']" class="inline-flex items-center gap-2 bg-aussiered hover:bg-aussiered-hover text-white font-bold px-8 py-4 rounded-full transition-colors">Book from AUD ${{ $site['packages'][$page['book']]['price'] }}</x-book-button>
            <p class="text-sm font-semibold mt-3">≈ {{ App\Support\Price::idr($site['packages'][$page['book']]['price']) }}</p>
        </div>
        <dl class="divide-y divide-white/20">
            @foreach ($page['times'] as $area => $time)
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-semibold">{{ $area }}</dt>
                    <dd class="text-slate-200 text-right whitespace-nowrap">{{ $time }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
