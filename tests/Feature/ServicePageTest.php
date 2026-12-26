<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ServicePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['app.url' => 'https://example.test']);
    }

    /** @return array<string, array{string}> */
    public static function slugs(): array
    {
        return ['activities' => ['bali-activities'], 'tours' => ['custom-bali-tours'], 'airport' => ['bali-airport-transfer']];
    }

    #[DataProvider('slugs')]
    public function test_page_has_its_own_seo(string $slug): void
    {
        $page = config("service_pages.{$slug}");
        $html = $this->get("/{$slug}")->assertOk()
            ->assertSee('<title>'.e($page['title']).'</title>', false)
            ->assertSee('<meta name="description" content="'.e($page['description']).'">', false)
            ->assertSee("<link rel=\"canonical\" href=\"https://example.test/{$slug}\">", false)
            ->assertDontSee(':price')
            ->assertDontSee(':idr')
            ->getContent();

        $this->assertLessThanOrEqual(60, mb_strlen($page['title']));
        $this->assertLessThanOrEqual(160, mb_strlen($page['description']));
        $this->assertSame(1, substr_count($html, '<h1'));

        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $match);
        $types = array_map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR)['@type'], $match[1]);
        $this->assertSame(['TravelAgency', 'Service', 'BreadcrumbList'], $types);
    }

    #[DataProvider('slugs')]
    public function test_home_page_links_to_it(string $slug): void
    {
        // Header menu twice (desktop and mobile), service card and footer.
        $this->assertSame(4, substr_count($this->get('/')->getContent(), 'href="'.route('service', $slug).'"'));
    }

    public function test_tour_builder_returns_to_the_page_it_was_sent_from(): void
    {
        $from = route('service', 'custom-bali-tours');

        $this->from($from)->post('/custom-tour', ['days' => 3, 'travellers' => 2, 'arrival_date' => today()->toDateString()])
            ->assertRedirect($from.'#custom-tour')->assertSessionHas('quote');
        $this->from($from)->post('/custom-tour', [])->assertRedirect($from.'#custom-tour');
    }

    public function test_unknown_page_is_not_found(): void
    {
        $this->get('/no-such-service')->assertNotFound();
    }
}
