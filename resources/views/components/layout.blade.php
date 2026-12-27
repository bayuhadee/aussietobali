@props(['title' => config('aussietobali.seo.title'), 'description' => config('aussietobali.seo.description'), 'path' => '', 'schemas' => [], 'noindex' => false])
@use('App\Support\Seo')
<!DOCTYPE html>
<html lang="en-AU" class="scroll-smooth scroll-pt-20">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    @if ($noindex)<meta name="robots" content="noindex">@endif
    <link rel="canonical" href="{{ Seo::url($path) }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="AussieToBali">
    <meta property="og:locale" content="en_AU">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ Seo::url($path) }}">
    <meta property="og:image" content="{{ Seo::url('images/share.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="AussieToBali kangaroo logo with a red suitcase">
    <meta name="twitter:card" content="summary_large_image">
    @foreach ([Seo::schema(), ...$schemas] as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
    <meta name="theme-color" content="#001B54">
    <link rel="icon" href="{{ asset('images/icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-clip">
    {{ $slot }}
</body>
</html>
