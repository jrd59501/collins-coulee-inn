<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Logging in and making an account
class LoginTest extends TestCase
{
    // Gives every test a fresh, empty database
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Log in');
    }

    public function test_guest_can_log_in_with_the_right_password(): void
    {
        $user = User::factory()->create(['password' => 'Right-Password-1']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Right-Password-1',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect();
    }

    public function test_wrong_password_does_not_log_in(): void
    {
        $user = User::factory()->create(['password' => 'Right-Password-1']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_register_needs_matching_passwords(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sam Guest',
            'email' => 'sam@example.com',
            'password' => 'Good-Password-1',
            'password_confirmation' => 'Different-Password-1',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'sam@example.com']);
    }

    public function test_register_needs_a_real_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sam Guest',
            'email' => 'not-an-email',
            'password' => 'Good-Password-1',
            'password_confirmation' => 'Good-Password-1',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_register_makes_a_guest_account(): void
    {
        $this->post('/register', [
            'name' => 'Sam Guest',
            'email' => 'sam@example.com',
            'password' => 'Good-Password-1',
            'password_confirmation' => 'Good-Password-1',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'sam@example.com', 'role' => 'guest']);
        $this->assertAuthenticated();
    }

    public function test_nobody_can_make_themselves_a_manager_when_they_register(): void
    {
        // Someone adds role=manager to the form by hand
        $this->post('/register', [
            'name' => 'Sneaky Person',
            'email' => 'sneaky@example.com',
            'password' => 'Good-Password-1',
            'password_confirmation' => 'Good-Password-1',
            'role' => 'manager',
        ]);

        // role isn't fillable, so it stays guest
        $this->assertDatabaseHas('users', ['email' => 'sneaky@example.com', 'role' => 'guest']);
    }

    public function test_passwords_are_not_saved_as_plain_text(): void
    {
        $user = User::factory()->create(['password' => 'Right-Password-1']);

        $this->assertNotEquals('Right-Password-1', $user->fresh()->password);
    }
}
