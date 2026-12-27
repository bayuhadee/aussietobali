<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewHomePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_page_is_a_hidden_draft_with_consistent_prices(): void
    {
        $html = $this->get('/home-new')->assertOk()
            ->assertSee('Discover Bali Your Way')
            ->assertSee('<meta name="robots" content="noindex">', false)
            ->assertSee('AUD $'.config('aussietobali.packages.nusa-penida.price'))
            ->assertSee('AUD $'.config('aussietobali.packages.uluwatu-kecak.price'))
            ->assertSee('Price on request')
            ->assertDontSee('Hidden when live')
            ->assertDontSee('Sarah M.')
            ->assertDontSee('24/7')
            ->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->get('/')->assertDontSee('noindex')->assertDontSee('home-new');
        $this->get('/sitemap.xml')->assertDontSee('home-new');
    }

    public function test_whatsapp_links_use_the_number_and_name_the_tour(): void
    {
        $html = $this->get('/home-new')->getContent();
        preg_match_all('~https://wa\.me/(\d+)\?text=([^"]+)~', $html, $links);

        $this->assertSame([config('aussietobali.whatsapp')], array_values(array_unique($links[1])));
        $messages = implode('|', array_map('rawurldecode', $links[2]));
        foreach ([...array_column(config('home_new.tours'), 'title'), 'Airport Transfer'] as $name) {
            $this->assertStringContainsString("I'm interested in booking the {$name}.\n\nTravel Date:\n", $messages);
        }
    }

    public function test_trip_form_opens_whatsapp_with_the_details(): void
    {
        $date = today()->addMonth();
        $location = $this->post('/trip-enquiry', [
            'travel_date' => $date->toDateString(), 'travellers' => 4, 'accommodation' => 'Seminyak & Co', 'places' => 'Ubud', 'requests' => '',
        ])->assertRedirect()->headers->get('Location');

        parse_str(parse_url($location, PHP_URL_QUERY), $query);
        $this->assertStringStartsWith('https://wa.me/6281350908676?', $location);
        $this->assertSame("Hi Aussie to Bali! I'd like help planning a personalised Bali trip.\nTravel Date: {$date->format('D j F Y')}\nNumber of Travellers: 4\nHotel Location: Seminyak & Co\nPlaces to Visit: Ubud\nCould you please provide availability and the total price?", $query['text']);
    }

    public function test_trip_form_returns_to_the_form_when_details_are_missing(): void
    {
        $this->from('/home-new')->post('/trip-enquiry', ['travellers' => 0])
            ->assertRedirect(url('/home-new').'#plan')
            ->assertSessionHasErrorsIn('trip', ['travel_date', 'travellers', 'accommodation']);
    }

    public function test_real_team_vehicles_and_reviews_are_shown(): void
    {
        config([
            'home_new.team' => [['name' => 'Test Person', 'role' => 'Driver', 'languages' => 'English', 'intro' => 'Hello', 'photo' => 'icon.png']],
            'home_new.vehicles' => [['type' => 'Test Van', 'passengers' => 5, 'luggage' => '4 suitcases', 'amenities' => ['Air conditioning'], 'photo' => 'icon.png']],
            'aussietobali.reviews.0.verified' => true,
        ]);

        $this->get('/home-new')->assertOk()->assertSeeInOrder(['Test Person', 'Test Van', 'Experiences Shared by Our Guests']);
    }
}
