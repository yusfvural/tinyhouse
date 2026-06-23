<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a guest cannot access the admin dashboard.
     */
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertStatus(302); // 302: Redirect
        $response->assertRedirect('/login');
    }

    /**
     * Test that a non-admin user cannot access the admin dashboard.
     */
    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        // 'tenant' rolünde bir kullanıcı oluştur ve giriş yap
        $user = User::factory()->create(['role' => 'tenant']);
        $this->actingAs($user);

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(403); // 403: Forbidden
    }
} 