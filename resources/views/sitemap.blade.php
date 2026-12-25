@php
    $paths = ['', ...array_keys(config('service_pages'))];
    foreach (config('package_pages') as $page) {
        $paths[] = 'bali-activities/'.$page['slug'];
    }
@endphp
{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($paths as $path)
    <url><loc>{{ App\Support\Seo::url($path) }}</loc></url>
@endforeach
</urlset>
