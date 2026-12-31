<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_demo_password_can_be_changed_for_the_online_site(): void
    {
        config(['dastmaya.demo_password' => 'a-long-secret-one']);
        $this->seed(UserSeeder::class);

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'password']);
        $this->assertGuest();

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'a-long-secret-one']);
        $this->assertAuthenticated();
    }

    public function test_user_can_log_in_with_the_right_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_log_in_with_a_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
