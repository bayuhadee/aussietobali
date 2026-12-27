@php($links = ['#tours' => 'Tours', '#airport' => 'Airport Transfers', '#plan' => 'Custom Trips', '#how' => 'How to Book', '#why' => 'About Us'])
<header class="sticky top-0 z-50 bg-white border-b border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between gap-6 h-20">
        <x-brand :href="route('home-new')" />
        <nav class="hidden lg:flex items-center gap-7 font-medium text-charcoal" aria-label="Main">
            @foreach ($links as $href => $label)
                <a href="{{ $href }}" class="hover:text-leaf transition-colors">{{ $label }}</a>
            @endforeach
        </nav>
        <x-wa-button class="max-lg:hidden bg-leaf hover:bg-leaf-dark text-white px-5 py-2.5">Book Now</x-wa-button>
        <button id="mobileMenuBtn" type="button" class="lg:hidden w-12 h-12 rounded-lg text-charcoal" aria-label="Menu" aria-expanded="false" aria-controls="mobileMenu"><i class="fa-solid fa-bars text-2xl"></i></button>
    </div>
    <div id="mobileMenu" class="hidden lg:hidden border-t border-stone-200 px-4 py-3">
        @foreach ($links as $href => $label)
            <a href="{{ $href }}" class="block px-3 py-3 font-medium text-charcoal rounded-lg hover:bg-sand">{{ $label }}</a>
        @endforeach
    </div>
</header>
