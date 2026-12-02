<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_redirects_guests_to_login_and_renders_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));

        $this->get(route('login'))->assertStatus(200)->assertSee('Masuk ke Mode Kasir');
    }
}
