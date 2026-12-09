<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalog_page_returns_a_successful_response(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_a_guest_can_open_the_login_page(): void
    {
        $this->get('/masuk')->assertOk();
    }

    public function test_customers_cannot_open_the_admin_area(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/buku')
            ->assertForbidden();
    }

    public function test_an_admin_can_open_the_admin_book_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/buku')
            ->assertOk();
    }
}
