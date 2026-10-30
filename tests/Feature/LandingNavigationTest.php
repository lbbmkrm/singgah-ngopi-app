<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_login_link_on_landing_page(): void
    {
        $this->get(route('home'))
            ->assertSuccessful()
            ->assertSee('Masuk')
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_authenticated_user_sees_dashboard_link_on_landing_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertSuccessful()
            ->assertSee('Ke Dashboard')
            ->assertSee('href="'.route('dashboard').'"', false);
    }
}
