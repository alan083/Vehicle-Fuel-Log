<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')->assertStatus(200)->assertSee('Admin Login');
    }

    public function test_authenticated_admin_can_access_home(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('Vehicle Fuel Logs');
    }
}
