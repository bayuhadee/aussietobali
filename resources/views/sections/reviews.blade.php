<section id="reviews" class="py-20 bg-softbg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-aussiered font-bold text-xs uppercase tracking-widest">Testimonials</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-2 mb-3">What Fellow Aussies Say</h2>
            <p class="text-slate-600 text-sm">Reviews from travellers who explored Bali with us.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach ($reviews as $review)
                <figure class="bg-white rounded-3xl p-7 shadow-md border border-slate-100 flex flex-col">
                    @unless ($review['verified'])<x-sample-tag class="mb-3" />@endunless
                    <x-stars class="text-sm mb-4" />
                    <blockquote class="text-slate-700 text-sm leading-relaxed flex-1 mb-6">"{{ $review['text'] }}"</blockquote>
                    <figcaption class="flex items-center gap-3 pt-4 border-t border-slate-100">
                        <span class="w-10 h-10 rounded-full {{ $loop->even ? 'bg-aussiered' : 'bg-navy' }} text-white font-bold text-sm flex items-center justify-center" aria-hidden="true">{{ $review['initials'] }}</span>
                        <span>
                            <span class="block font-bold text-navy text-sm">{{ $review['name'] }}</span>
                            <span class="block text-xs text-slate-500">{{ $review['city'] }}</span>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
