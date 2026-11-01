<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_has_brand_and_local_seo_metadata(): void
    {
        $response = $this->get(route('home'))->assertSuccessful();

        $response
            ->assertSee('<title>Singgah Ngopi | Kedai Kopi di Sei Mencirim</title>', false)
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical" href="https://singgah-ngopi.lbbmkrm.me/"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('"@context": "https://schema.org"', false)
            ->assertSee('"@type": "CafeOrCoffeeShop"', false)
            ->assertSee('Kopi sanger', false)
            ->assertSee('Desa Sei Mencirim', false);

        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_sitemap_contains_only_the_public_homepage(): void
    {
        $this->get(route('sitemap'))
            ->assertSuccessful()
            ->assertHeader('content-type', 'application/xml')
            ->assertSee('<loc>https://singgah-ngopi.lbbmkrm.me/</loc>', false)
            ->assertDontSee('/dashboard', false)
            ->assertDontSee('/auth/login', false);
    }

    public function test_login_page_is_not_indexed(): void
    {
        $this->get(route('login'))
            ->assertSuccessful()
            ->assertSee('name="robots" content="noindex, nofollow"', false);
    }

    public function test_robots_txt_references_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertIsString($robots);
        $this->assertStringContainsString('Allow: /', $robots);
        $this->assertStringContainsString(
            'Sitemap: https://singgah-ngopi.lbbmkrm.me/sitemap.xml',
            $robots,
        );
    }
}
