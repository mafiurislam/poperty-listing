<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_as_seller(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Seller',
            'email' => 'seller_test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'phone' => '9876543210',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'seller_test@example.com',
            'role' => 'seller',
            'phone' => '9876543210',
        ]);

        $user = User::where('email', 'seller_test@example.com')->first();
        $this->assertNotNull($user->sellerProfile);

        $response->assertRedirect('/seller/dashboard');
    }
}
