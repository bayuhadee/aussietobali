<?php

namespace App\Support;

class Seo
{
    /** Absolute URL based on APP_URL, so every domain alias shares one canonical address. */
    public static function url(string $path = ''): string
    {
        return rtrim(config('app.url'), '/').'/'.ltrim($path, '/');
    }

    /** @return array<string, mixed> schema.org data for the business and its tours */
    public static function schema(): array
    {
        $site = config('aussietobali');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            '@id' => self::url('#business'),
            'name' => 'AussieToBali',
            'description' => $site['seo']['description'],
            'url' => self::url(),
            'logo' => self::url('images/logo.jpg'),
            'image' => self::url('images/share.jpg'),
            'telephone' => '+'.$site['whatsapp'],
            'areaServed' => ['@type' => 'Place', 'name' => 'Bali, Indonesia'],
            'sameAs' => array_values(array_filter($site['socials'])),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Bali tours and transfers',
                'itemListElement' => collect($site['packages'])
                    ->filter(fn (array $package) => $package['price'])
                    ->map(fn (array $package) => [
                        '@type' => 'Offer',
                        'itemOffered' => array_filter([
                            '@type' => 'Service',
                            'name' => $package['name'],
                            'description' => $package['description'] ?? null,
                        ]),
                        'priceSpecification' => [
                            '@type' => 'PriceSpecification',
                            'minPrice' => $package['price'],
                            'priceCurrency' => 'AUD',
                        ],
                    ])->values()->all(),
            ],
        ];

        if ($site['contact_confirmed']) {
            $schema['email'] = $site['email'];
            $schema['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $site['address'], 'addressRegion' => 'Bali', 'addressCountry' => 'ID'];
        }

        return $schema;
    }

    /**
     * @param  array<string, mixed>  $page
     * @return list<array<string, mixed>>
     */
    public static function servicePage(string $slug, array $page): array
    {
        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $page['name'],
                'description' => $page['description'],
                'url' => self::url($slug),
                'image' => $page['image'],
                'areaServed' => ['@type' => 'Place', 'name' => 'Bali, Indonesia'],
                'provider' => ['@id' => self::url('#business')],
            ],
            self::breadcrumbs(['' => 'Home', $slug => $page['name']]),
        ];
    }

    /**
     * @param  array<string, mixed>  $package
     * @param  array<string, mixed>  $page
     * @return list<array<string, mixed>>
     */
    public static function packagePage(string $path, array $package, array $page): array
    {
        return [
            [
                '@context' => 'https://schema.org',
                '@type' => 'TouristTrip',
                'name' => $package['name'],
                'description' => $page['description'],
                'url' => self::url($path),
                'image' => [$page['image'], ...array_column($page['gallery'], 'image')],
                'itinerary' => [
                    '@type' => 'ItemList',
                    'itemListElement' => array_map(
                        fn (array $stop, int $index) => ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $stop['title']],
                        $page['plan'],
                        array_keys($page['plan']),
                    ),
                ],
                'provider' => ['@id' => self::url('#business')],
                'offers' => [
                    '@type' => 'Offer',
                    'url' => self::url($path),
                    'priceSpecification' => ['@type' => 'PriceSpecification', 'minPrice' => $package['price'], 'priceCurrency' => 'AUD'],
                ],
            ],
            self::breadcrumbs(['' => 'Home', 'bali-activities' => 'Bali Activities', $path => $package['name']]),
        ];
    }

    /**
     * @param  array<string, string>  $trail  page names keyed by path
     * @return array<string, mixed>
     */
    private static function breadcrumbs(array $trail): array
    {
        $items = [];
        foreach ($trail as $path => $name) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $name, 'item' => self::url($path)];
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
}
