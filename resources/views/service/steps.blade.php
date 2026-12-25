<section class="py-20 bg-softbg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mb-10">{{ $page['steps_heading'] }}</h2>
        <ol class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($page['steps'] as $step)
                <li class="flex md:flex-col gap-4">
                    <span class="w-12 h-12 rounded-full bg-navy text-white text-lg font-extrabold flex items-center justify-center shrink-0" aria-hidden="true">{{ $loop->iteration }}</span>
                    <div>
                        <h3 class="text-lg font-bold text-navy mb-1">{{ $step['title'] }}</h3>
                        <p class="text-slate-600 leading-relaxed">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
