@props(['tagline' => null, 'dark' => false, 'href' => route('home')])
<a href="{{ $href }}" {{ $attributes->class('inline-flex items-center gap-3 group') }}>
    <img src="{{ asset('images/logo.jpg') }}" alt="" width="48" height="48"
         class="h-12 w-12 object-contain rounded-xl bg-white p-0.5 transition-transform group-hover:scale-105">
    <span class="flex flex-col leading-tight">
        <span class="text-xl sm:text-2xl font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-navy' }}">Aussie<span class="text-aussiered">To</span>Bali</span>
        @if ($tagline)
            <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">{{ $tagline }}</span>
        @endif
    </span>
</a>
