<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_home_page_shows_packages_and_contact_details(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Ubud Jungle & ATV Adventure')
            ->assertSee('AUD $65')
            ->assertSee('Explore Bali with a Trusted Local Team')
            ->assertSee('https://wa.me/6281350908676')
            ->assertSee('https://www.facebook.com/aussietobali');
    }

    public function test_rupiah_prices_follow_the_rate(): void
    {
        config(['aussietobali.idr_rate' => 12010]);

        $this->get('/')->assertSee('≈ IDR 780,000')->assertSee('≈ IDR 1,020,000');
        $this->get('/bali-activities/ubud-atv-adventure')->assertSee('≈ IDR 780,000');
        $this->get('/bali-airport-transfer')->assertSee('about IDR 300,000');
    }

    public function test_home_page_has_seo_tags(): void
    {
        config(['app.url' => 'https://example.test']);
        $html = $this->get('/')->assertOk()
            ->assertSee('<link rel="canonical" href="https://example.test/">', false)
            ->assertSee('content="https://example.test/images/share.jpg"', false)
            ->getContent();

        $this->assertFileExists(public_path('images/share.jpg'));
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $match);
        $schema = json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('TravelAgency', $schema['@type']);
        $this->assertCount(5, $schema['hasOfferCatalog']['itemListElement']);
        $this->assertArrayNotHasKey('address', $schema);

        config(['aussietobali.contact_confirmed' => true]);
        $this->get('/')->assertSee('PostalAddress');
    }

    public function test_sitemap_lists_every_page(): void
    {
        config(['app.url' => 'https://example.test']);
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $urls = [];
        foreach (simplexml_load_string($response->getContent())->url as $url) {
            $urls[] = (string) $url->loc;
        }
        $this->assertSame(['https://example.test/', 'https://example.test/bali-activities', 'https://example.test/custom-bali-tours', 'https://example.test/bali-airport-transfer', ...array_map(fn ($page) => 'https://example.test/bali-activities/'.$page['slug'], array_values(config('package_pages')))], $urls);
    }

    public function test_unverified_social_proof_is_hidden_outside_local(): void
    {
        $this->get('/')->assertDontSee('Sarah M.')->assertDontSee('1,200+');

        config(['aussietobali.reviews.0.verified' => true]);
        $this->get('/')->assertSee('Sarah M.')->assertDontSee('Chloe T.');
    }

    public function test_unverified_social_proof_is_labelled_in_local(): void
    {
        $this->app['env'] = 'local';
        $this->get('/')->assertSee('Sarah M.')->assertSee('Sample, hidden when live');
    }

    public function test_booking_redirects_to_whatsapp(): void
    {
        $date = today()->addWeek();
        $response = $this->post('/booking', ['package' => 'ubud-atv', 'name' => 'Tom & Jo #1', 'date' => $date->toDateString(), 'guests' => 3]);

        $response->assertRedirect();
        $url = $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/6281350908676?text=', $url);
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame("G'day AussieToBali! My name is Tom & Jo #1. I'd like to book \"Ubud Jungle & ATV Adventure\" (from AUD \$65) for 3 travellers on {$date->format('D j F Y')}. Can you send me availability and final AUD quote? Cheers!", $query['text']);
    }

    public function test_every_whatsapp_button_uses_the_admin_number_and_its_own_message(): void
    {
        $html = $this->get('/')->getContent();

        preg_match_all('/data-book="([^"]+)" data-title="([^"]+)"/', $html, $buttons, PREG_SET_ORDER);
        $this->assertCount(7, $buttons);
        $this->assertEqualsCanonicalizing(array_keys(config('aussietobali.packages')), array_values(array_unique(array_column($buttons, 1))));

        foreach ($buttons as [, $package, $title]) {
            $url = $this->post('/booking', ['package' => $package, 'name' => 'Tom', 'date' => today()->toDateString(), 'guests' => 2])
                ->headers->get('Location');
            $this->assertStringStartsWith('https://wa.me/6281350908676?text=', $url);
            $this->assertStringContainsString('"'.html_entity_decode($title, ENT_QUOTES).'"', rawurldecode($url));
        }

        preg_match_all('~https://wa\.me/[^"]*~', $html, $links);
        $this->assertNotEmpty($links[0]);
        foreach ($links[0] as $link) {
            $this->assertMatchesRegularExpression('~^https://wa\.me/6281350908676\?text=.+~', $link);
        }
    }

    public function test_booking_rejects_bad_input_and_reopens_the_modal(): void
    {
        $this->from('/')->followingRedirects()
            ->post('/booking', ['package' => 'airport', 'name' => '', 'date' => today()->subDay()->toDateString(), 'guests' => 99])
            ->assertOk()->assertSee('data-reopen="airport"', false)->assertSee('The name field is required.');
    }

    public function test_booking_rejects_unknown_package(): void
    {
        $this->post('/booking', ['package' => 'nope', 'name' => 'A', 'date' => today()->toDateString(), 'guests' => 1])
            ->assertSessionHasErrors('package', null, 'booking');
    }

    public function test_custom_tour_prepares_a_message(): void
    {
        $this->followingRedirects()
            ->post('/custom-tour', ['days' => 1, 'travellers' => 1, 'arrival_date' => today()->addDay()->toDateString(), 'interests' => ['food']])
            ->assertOk()
            ->assertSee('We are 1 traveller arriving on')
            ->assertSee('for 1 day.')
            ->assertSee('Local Food & Cafes');
    }

    public function test_custom_tour_rejects_unknown_interest(): void
    {
        $this->post('/custom-tour', ['days' => 5, 'travellers' => 2, 'arrival_date' => today()->toDateString(), 'interests' => ['x']])
            ->assertSessionHasErrors('interests.0', null, 'tour');
    }
}
