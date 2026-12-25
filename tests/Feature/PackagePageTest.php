<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PackagePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['app.url' => 'https://example.test']);
    }

    /** @return array<string, array{string}> */
    public static function packages(): array
    {
        return ['ubud' => ['ubud-atv'], 'penida' => ['nusa-penida'], 'uluwatu' => ['uluwatu-kecak'], 'batur' => ['batur-jeep']];
    }

    #[DataProvider('packages')]
    public function test_page_has_its_own_content_and_seo(string $key): void
    {
        $page = config("package_pages.{$key}");
        $price = config("aussietobali.packages.{$key}.price");
        $description = str_replace(':price', (string) $price, $page['description']);

        $html = $this->get("/bali-activities/{$page['slug']}")->assertOk()
            ->assertSee('<title>'.e($page['title']).'</title>', false)
            ->assertSee('<meta name="description" content="'.e($description).'">', false)
            ->assertSee("<link rel=\"canonical\" href=\"https://example.test/bali-activities/{$page['slug']}\">", false)
            ->assertSee("data-book=\"{$key}\"", false)
            ->assertDontSee(':price')
            ->getContent();

        $this->assertLessThanOrEqual(60, mb_strlen($page['title']));
        $this->assertLessThanOrEqual(160, mb_strlen($description));
        $this->assertCount(5, $page['gallery']);
        $this->assertSame(1, substr_count($html, '<h1'));

        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $match);
        $schemas = array_map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $match[1]);
        $this->assertSame(['TravelAgency', 'TouristTrip', 'BreadcrumbList'], array_column($schemas, '@type'));
        $this->assertCount(3, $schemas[2]['itemListElement']);
    }

    #[DataProvider('packages')]
    public function test_cards_link_to_it(string $key): void
    {
        $link = 'href="'.route('package', config("package_pages.{$key}.slug")).'"';

        $this->get('/')->assertSee($link, false);
        $this->get('/bali-activities')->assertSee($link, false);
    }
}
