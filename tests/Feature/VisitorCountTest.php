<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Date;
use Tests\TestCase;

class VisitorCountTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->file = tempnam(sys_get_temp_dir(), 'visitors');
        config(['aussietobali.visitors_file' => $this->file]);
        $this->withCredentials();
    }

    protected function tearDown(): void
    {
        @unlink($this->file);
        parent::tearDown();
    }

    public function test_a_visitor_counts_once_per_day_month_and_year(): void
    {
        Date::setTestNow('2026-12-30 10:00');
        $this->visit(null, 1, 1, 1);
        $this->visit('2026-12-30', 1, 1, 1);
        $this->visit(null, 2, 2, 2);

        Date::setTestNow('2026-12-31 10:00');
        $this->visit('2026-12-30', 1, 2, 2);

        Date::setTestNow('2027-01-01 10:00');
        $this->visit('2026-12-31', 1, 1, 1);
    }

    public function test_bots_and_bad_cookies(): void
    {
        $this->withHeader('User-Agent', 'Googlebot/2.1')->postJson('/visit')->assertExactJson(['day' => 0, 'month' => 0, 'year' => 0]);
        $this->withHeader('User-Agent', 'Mozilla/5.0');
        $this->visit('nonsense', 1, 1, 1);
    }

    public function test_footer_shows_the_totals_on_every_kind_of_page(): void
    {
        $now = Date::now();
        file_put_contents($this->file, json_encode(['day' => [$now->format('Y-m-d') => 7], 'month' => [$now->format('Y-m') => 321], 'year' => [$now->format('Y') => 4567]]));

        foreach (['/', '/bali-activities', '/bali-activities/nusa-penida-day-trip'] as $url) {
            $this->get($url)->assertOk()->assertSeeInOrder(['Today', '7', 'This month', '321', 'This year', '4,567']);
        }
    }

    public function test_pages_still_open_when_the_file_is_missing_or_broken(): void
    {
        file_put_contents($this->file, 'not json');
        $this->get('/')->assertOk();
        $this->visit(null, 1, 1, 1);

        config(['aussietobali.visitors_file' => '/no/such/folder/visitors.json']);
        $this->get('/')->assertOk();
        $this->postJson('/visit')->assertOk();
    }

    private function visit(?string $lastVisit, int $day, int $month, int $year): void
    {
        $this->defaultCookies = array_filter(['last_visit' => $lastVisit]);
        $this->postJson('/visit')->assertOk()
            ->assertExactJson(['day' => $day, 'month' => $month, 'year' => $year])
            ->assertCookie('last_visit', Date::now()->toDateString());
    }
}
