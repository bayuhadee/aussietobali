@props(['page', 'crumbs'])
<section class="relative overflow-hidden bg-navy">
    <img src="{{ $page['image'] }}" alt="{{ $page['alt'] }}" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover">
    <div class="hero-overlay absolute inset-0"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-20 sm:pb-28 text-white">
        <nav aria-label="Breadcrumb" class="text-sm mb-14 sm:mb-20">
            <ol class="flex flex-wrap items-center gap-2">
                @foreach ($crumbs as $label => $url)
                    @if ($url)
                        <li><a href="{{ $url }}" class="underline underline-offset-4 hover:no-underline">{{ $label }}</a></li>
                        <li aria-hidden="true">/</li>
                    @else
                        <li aria-current="page" class="font-semibold">{{ $label }}</li>
                    @endif
                @endforeach
            </ol>
        </nav>
        <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight tracking-tight max-w-2xl mb-5">{{ $page['h1'] }}</h1>
        <p class="text-lg text-slate-100 leading-relaxed max-w-xl mb-8">{{ $page['intro'] }}</p>
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">{{ $slot }}</div>
    </div>
</section>
