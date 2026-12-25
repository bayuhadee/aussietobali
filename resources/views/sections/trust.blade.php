<section class="bg-softbg border-b border-slate-200/70" aria-label="Why travellers can relax">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
        @foreach ($site['trust'] as $badge)
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                <div class="shrink-0 w-12 h-12 rounded-2xl {{ isset($badge['highlight']) ? 'bg-aussiered' : 'bg-navy' }} text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid {{ $badge['icon'] }} text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-navy text-sm sm:text-base">{{ $badge['title'] }}</p>
                    <p class="text-xs sm:text-sm text-slate-600">{{ $badge['text'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
