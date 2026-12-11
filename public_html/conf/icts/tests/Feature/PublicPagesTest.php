<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Guards the public conference pages: every page loads, shows the
 * ICTS 2027 identity, and no longer shows outdated ICTS 2023 content.
 */
class PublicPagesTest extends TestCase
{
    /**
     * @return array<string, array{0: string}>
     */
    public function publicPages(): array
    {
        return [
            'home' => ['/'],
            'committee' => ['/committee'],
            'guidelines' => ['/guidelines'],
            'registration' => ['/registration'],
            'program schedule' => ['/program-schedule'],
        ];
    }

    /**
     * @dataProvider publicPages
     */
    public function test_page_loads_with_2027_identity(string $path): void
    {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee('ICTS 2027', false);
        $response->assertSee('Dr. Kelly Rossa Sungkono, S.Kom., M.Kom.', false);
        $response->assertSee('Empowering the Future through Intelligent and Connected Technologies', false);
    }

    /**
     * @dataProvider publicPages
     */
    public function test_page_has_no_outdated_2023_content(string $path): void
    {
        $response = $this->get($path);

        $response->assertDontSee('2023', false);
        $response->assertDontSee('Baskoro Adi Pratomo', false);
        $response->assertDontSee('icts2023.edas.info', false);
    }

    public function test_committee_page_lists_confirmed_2027_committee(): void
    {
        $response = $this->get('/committee');

        $response->assertSee('Nurul Fajrin Ariyani, S.Kom., M.Sc.', false);
        $response->assertSee('Ibrahim Ferel', false);
        $response->assertSee('Kemas Muhammad Athariq', false);
        $response->assertSee('assets/img/committee/general-chair-kelly-rossa-sungkono.jpg', false);
        $response->assertSee('assets/img/committee/tpc-nurul-fajrin-ariyani.jpg', false);
    }

    public function test_unconfirmed_fees_are_not_published(): void
    {
        $response = $this->get('/guidelines');

        $response->assertSee('Registration fees for ICTS 2027 will be announced soon.', false);
        $response->assertDontSee('IDR', false);
        $response->assertDontSee('USD', false);
    }

    /**
     * @dataProvider publicPages
     */
    public function test_page_is_mobile_ready(string $path): void
    {
        $response = $this->get($path);

        // Without this tag phones render the page at desktop width (the header bug).
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
        // Shared header with a menu button for small screens.
        $response->assertSee('id="site-menu"', false);
        $response->assertSee('aria-label="Open menu"', false);
        // Footer logos are plain images (the old SVG showed black boxes in Safari).
        $response->assertDontSee('logofooter.svg', false);
        $response->assertSee('assets/img/footer/ieee-indonesia-section.png', false);
    }

    public function test_header_marks_the_current_page(): void
    {
        $this->get('/committee')->assertSee('aria-current="page"', false);
    }
}
