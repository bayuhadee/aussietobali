@php
    $lists = [
        ['What’s included', $page['included'], 'fa-circle-check text-green-700'],
        ['Ask us about', $page['ask'], 'fa-comment-dots text-navy'],
        ['What to bring', $page['bring'], 'fa-suitcase text-aussiered'],
    ];
@endphp
<x-layout :title="$page['title']" :description="$page['description']" :path="$path" :schemas="$schemas">
    @include('sections.header')
    <main>
        <x-page-hero :page="$page" :crumbs="['Home' => route('home'), 'Bali Activities' => route('service', 'bali-activities'), $package['name'] => null]">
            <x-book-button :package="$key" class="inline-flex items-center justify-center gap-2 bg-aussiered hover:bg-aussiered-hover text-white font-bold px-8 py-4 rounded-full shadow-xl transition-colors">
                <i class="fa-brands fa-whatsapp text-lg"></i><span>Book This Trip</span>
            </x-book-button>
            <div class="font-semibold sm:pl-2">
                <p>From <span class="text-2xl font-extrabold">AUD ${{ $package['price'] }}</span> <span class="text-slate-200">· {{ $package['duration'] }}</span></p>
                <p class="text-sm text-slate-200">≈ {{ App\Support\Price::idr($package['price']) }}</p>
            </div>
        </x-page-hero>

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-7">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mb-5">{{ $page['about_heading'] }}</h2>
                    @foreach ($page['about'] as $paragraph)
                        <p class="text-slate-600 text-lg leading-relaxed mb-4">{{ $paragraph }}</p>
                    @endforeach
                </div>
                <div class="lg:col-span-5 bg-softbg rounded-3xl p-7 self-start">
                    <h2 class="text-xl font-bold text-navy mb-4">Trip highlights</h2>
                    <ul class="space-y-3">
                        @foreach ($page['highlights'] as $highlight)
                            <li class="flex items-start gap-3 text-slate-700"><i class="fa-solid fa-star text-aussiered mt-1"></i><span>{{ $highlight }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <section class="pb-20 bg-white" aria-label="Photos">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($page['gallery'] as $item)
                    <figure @class(['relative overflow-hidden rounded-2xl bg-navy group', 'col-span-2 lg:row-span-2 aspect-[4/3] lg:aspect-auto' => $loop->first, 'aspect-square' => ! $loop->first])>
                        <img src="{{ $item['image'] }}" alt="{{ $item['caption'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <figcaption class="absolute inset-x-0 bottom-0 px-3 sm:px-4 pt-10 pb-3 text-white text-xs sm:text-sm font-semibold bg-linear-to-t from-navy-dark/90 to-transparent">{{ $item['caption'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>

        <section class="py-20 bg-navy text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-4">
                    <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">How the day runs</h2>
                    <p class="text-slate-200 leading-relaxed mb-8">A sample plan. Your times depend on where you’re staying, the season and the traffic, and we confirm them when you book.</p>
                    <x-book-button :package="$key" class="inline-flex items-center gap-2 bg-aussiered hover:bg-aussiered-hover text-white font-bold px-8 py-4 rounded-full transition-colors">Check My Date</x-book-button>
                </div>
                <ol class="lg:col-span-8 divide-y divide-white/20">
                    @foreach ($page['plan'] as $stop)
                        <li class="grid grid-cols-[5.5rem_1fr] sm:grid-cols-[8rem_1fr] gap-4 py-5 first:pt-0">
                            <span class="font-bold">{{ $stop['time'] }}</span>
                            <div>
                                <h3 class="font-bold text-lg">{{ $stop['title'] }}</h3>
                                <p class="text-slate-200 leading-relaxed">{{ $stop['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="py-20 bg-softbg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach ($lists as [$heading, $items, $icon])
                    <div>
                        <h2 class="text-2xl font-extrabold text-navy mb-5">{{ $heading }}</h2>
                        <ul class="space-y-3">
                            @foreach ($items as $item)
                                <li class="flex items-start gap-3 text-slate-700"><i class="fa-solid {{ $icon }} mt-1"></i><span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        @include('service.faqs')
        @include('sections.packages', ['cards' => array_diff_key($cards, [$key => true]), 'heading' => 'You might also like', 'columns' => 'lg:grid-cols-3'])
    </main>
    @include('sections.footer')
    @include('sections.booking-modal')
</x-layout>
