<x-layout>
    @include('sections.header')
    <main>
        @include('sections.hero')
        @include('sections.trust')
        @include('sections.services')
        @include('sections.packages')
        @include('sections.custom-tour')
        @include('sections.why')
        @includeWhen($reviews, 'sections.reviews')
    </main>
    @include('sections.footer')
    @include('sections.booking-modal')
</x-layout>
