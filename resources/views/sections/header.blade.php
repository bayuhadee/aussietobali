@php
    $links = [
        route('home') => 'Home',
        route('service', 'bali-activities') => 'Activities',
        route('service', 'custom-bali-tours') => 'Custom Tours',
        route('service', 'bali-airport-transfer') => 'Airport Transfer',
        route('home').'#about' => 'About Us',
    ];
@endphp
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <x-brand tagline="Tours & Private Drivers" />

            <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-navy" aria-label="Main">
                @foreach ($links as $href => $label)
                    <a href="{{ $href }}" @if (url()->current() === $href) aria-current="page" @endif class="aria-[current=page]:text-aussiered hover:text-aussiered transition-colors">{{ $label }}</a>
                @endforeach
            </nav>

            <x-book-button class="hidden lg:inline-flex items-center gap-2 bg-aussiered hover:bg-aussiered-hover text-white text-sm font-bold px-5 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
                <i class="fa-brands fa-whatsapp text-lg"></i><span>Book Now</span>
            </x-book-button>

            <button id="mobileMenuBtn" type="button" class="lg:hidden p-3 rounded-lg text-navy hover:bg-softbg transition-colors" aria-label="Menu" aria-expanded="false" aria-controls="mobileMenu">
                <i class="fa-solid fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-5 space-y-2 shadow-lg">
        @foreach ($links as $href => $label)
            <a href="{{ $href }}" @if (url()->current() === $href) aria-current="page" @endif class="aria-[current=page]:text-aussiered block px-3 py-2.5 rounded-lg text-navy font-semibold hover:bg-softbg">{{ $label }}</a>
        @endforeach
        <x-book-button class="w-full mt-2 inline-flex items-center justify-center gap-2 bg-aussiered hover:bg-aussiered-hover text-white font-bold px-5 py-3 rounded-xl shadow-sm">
            <i class="fa-brands fa-whatsapp text-lg"></i><span>Book via WhatsApp</span>
        </x-book-button>
    </div>
</header>
