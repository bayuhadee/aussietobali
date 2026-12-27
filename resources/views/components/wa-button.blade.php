@props(['about' => null])
<a href="{{ App\Support\WhatsApp::enquiry($about) }}" target="_blank" rel="noopener" {{ $attributes->class('inline-flex items-center justify-center gap-2 font-semibold rounded-full transition-colors') }}><i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i><span>{{ $slot }}</span></a>
