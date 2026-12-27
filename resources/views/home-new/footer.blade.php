<footer class="bg-charcoal text-stone-300 pt-14 pb-24 lg:pb-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-white/15">
            <div>
                <x-brand dark :href="route('home-new')" class="mb-4" />
                <p class="leading-relaxed">Private tours, airport transfers and personalised day trips, arranged by your local Bali travel partner.</p>
            </div>
            <nav aria-label="Footer">
                <p class="text-white font-semibold mb-3">Explore</p>
                <ul class="space-y-2">
                    @foreach (['#tours' => 'Tours', '#airport' => 'Airport Transfers', '#plan' => 'Custom Trips', '#how' => 'How to Book'] as $href => $label)
                        <li><a href="{{ $href }}" class="hover:text-white">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div>
                <p class="text-white font-semibold mb-3">Popular tours</p>
                <ul class="space-y-2">
                    @foreach ($cards as $key => $package)
                        <li><a href="{{ route('package', config("package_pages.{$key}.slug")) }}" class="hover:text-white">{{ $package['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="text-white font-semibold mb-3">Contact</p>
                <ul class="space-y-2 break-words">
                    <li><a href="{{ App\Support\WhatsApp::enquiry() }}" target="_blank" rel="noopener" class="hover:text-white">WhatsApp {{ $site['whatsapp_display'] }}</a></li>
                    <li><a href="mailto:{{ $site['email'] }}" class="hover:text-white">{{ $site['email'] }}</a></li>
                    <li>{{ $site['address'] }}</li>
                </ul>
            </div>
        </div>
        @include('sections.visitors')
        <p class="pt-5 text-sm text-center sm:text-left">&copy; {{ now()->year }} Aussie to Bali. All rights reserved.</p>
    </div>
</footer>
