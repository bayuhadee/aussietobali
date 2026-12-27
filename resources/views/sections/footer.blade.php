@php($icons = ['instagram' => 'fa-instagram', 'facebook' => 'fa-facebook-f', 'tiktok' => 'fa-tiktok'])
<footer class="bg-navy-dark text-slate-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">
            <div>
                <x-brand dark class="mb-4" />
                <p class="text-sm text-slate-400 leading-relaxed mb-4">Tailor-made tours, thrilling activities, and reliable private drivers crafted specially for Australian travellers in Bali.</p>
                <div class="flex items-center gap-3">
                    @foreach (array_filter($site['socials']) as $name => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }}" class="w-11 h-11 rounded-full bg-white/10 hover:bg-aussiered text-white flex items-center justify-center transition-colors"><i class="fa-brands {{ $icons[$name] }}"></i></a>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-white font-bold text-base mb-4">Quick Links</p>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('service', 'bali-activities') }}" class="hover:text-white transition-colors">Bali Activities</a></li>
                    <li><a href="{{ route('service', 'custom-bali-tours') }}" class="hover:text-white transition-colors">Custom Bali Tours</a></li>
                    <li><a href="{{ route('service', 'bali-airport-transfer') }}" class="hover:text-white transition-colors">Bali Airport Transfer</a></li>
                    @if ($reviews)<li><a href="{{ route('home') }}#reviews" class="hover:text-white transition-colors">Aussie Guest Reviews</a></li>@endif
                </ul>
            </div>

            <div>
                <p class="text-white font-bold text-base mb-4">Get in Touch</p>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3"><i class="fa-brands fa-whatsapp text-green-400 mt-1"></i><a href="{{ App\Support\WhatsApp::link("G'day AussieToBali! I have a question about a Bali trip. Can you help me out? Cheers!") }}" target="_blank" rel="noopener" class="hover:text-white">{{ $site['whatsapp_display'] }} (24/7 Chat)</a></li>
                    <li class="flex items-start gap-3"><i class="fa-regular fa-envelope text-aussiered mt-1"></i><a href="mailto:{{ $site['email'] }}" class="hover:text-white">{{ $site['email'] }}</a></li>
                    <li class="flex items-start gap-3"><i class="fa-solid fa-location-dot text-aussiered mt-1"></i><span>{{ $site['address'] }}</span></li>
                </ul>
            </div>

            <div>
                <p class="text-white font-bold text-base mb-4">Accepted Payments</p>
                <p class="text-xs text-slate-400 mb-4">Pay securely in AUD or IDR — no sneaky bank surprises.</p>
                <div class="flex flex-wrap gap-2">
                    @foreach (['VISA' => 'bg-white text-navy', 'Mastercard' => 'bg-white text-navy', 'Wise' => 'bg-emerald-700 text-white', 'PayPal' => 'bg-blue-600 text-white'] as $method => $style)
                        <span class="px-3 py-1.5 rounded-lg {{ $style }} text-xs font-extrabold tracking-wide">{{ $method }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        @include('sections.visitors')

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
            <p>&copy; {{ now()->year }} AussieToBali. All rights reserved.</p>
            <p>Made with ❤️ in Bali for our mates Down Under.</p>
        </div>
    </div>
</footer>
