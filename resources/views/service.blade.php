@php($bookLabel = $page['book'] === 'airport' ? 'Book Airport Pickup' : 'Ask on WhatsApp')
<x-layout :title="$page['title']" :description="$page['description']" :path="$slug" :schemas="$schemas">
    @include('sections.header')
    <main>
        <x-page-hero :page="$page" :crumbs="['Home' => route('home'), $page['name'] => null]">
            @if ($page['cta'])
                <a href="{{ $page['cta']['href'] }}" class="inline-flex items-center justify-center bg-aussiered hover:bg-aussiered-hover text-white font-bold px-8 py-4 rounded-full shadow-xl transition-colors">{{ $page['cta']['label'] }}</a>
            @endif
            <x-book-button :package="$page['book']" @class(['inline-flex items-center justify-center gap-2 font-bold px-8 py-4 rounded-full transition-colors text-white', 'border-2 border-white hover:bg-white hover:text-navy' => $page['cta'], 'bg-aussiered hover:bg-aussiered-hover shadow-xl' => ! $page['cta']])>
                <i class="fa-brands fa-whatsapp text-lg"></i><span>{{ $bookLabel }}</span>
            </x-book-button>
        </x-page-hero>

        @if ($slug === 'bali-airport-transfer')
            @include('service.steps')
            @include('service.times')
        @endif

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mb-4">{{ $page['heading'] }}</h2>
                <p class="text-slate-600 leading-relaxed max-w-2xl mb-12">{{ $page['text'] }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-10">
                    @foreach ($page['items'] as $item)
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-softbg text-aussiered flex items-center justify-center shrink-0"><i class="fa-solid {{ $item['icon'] }} text-xl"></i></div>
                            <div>
                                <h3 class="text-lg font-bold text-navy mb-1">{{ $item['title'] }}</h3>
                                <p class="text-slate-600 leading-relaxed">{{ $item['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($slug === 'custom-bali-tours')
            @include('service.steps')
        @endif
        @includeWhen($page['include'], $page['include'] ?? 'service.steps')
        @include('service.faqs')
        @include('service.others')
    </main>
    @include('sections.footer')
    @include('sections.booking-modal')
</x-layout>
