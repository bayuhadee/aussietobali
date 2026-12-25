<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <h2 class="lg:col-span-4 text-3xl sm:text-4xl font-extrabold text-navy">Good to know</h2>
        <div class="lg:col-span-8 divide-y divide-slate-200">
            @foreach ($page['faqs'] as $faq)
                <div class="py-6 first:pt-0">
                    <h3 class="text-lg font-bold text-navy mb-2">{{ $faq['q'] }}</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
