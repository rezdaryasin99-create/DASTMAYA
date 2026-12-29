<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_customer_cannot_open_the_admin_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_open_the_admin_page(): void
    {
        $this->withoutVite();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/users')
            ->assertOk();
    }

    public function test_agent_cannot_open_the_admin_page(): void
    {
        $this->actingAs(User::factory()->agent()->create())
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_create_an_agent(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/users', $this->newAgent())
            ->assertRedirect('/admin/users');

        $this->assertSame(Role::Agent, User::where('email', 'new@example.com')->first()->role);
    }

    public function test_agent_cannot_create_users(): void
    {
        $this->actingAs(User::factory()->agent()->create())
            ->post('/admin/users', $this->newAgent())
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'new@example.com']);
    }

    public function test_admin_deletes_an_agent_and_keeps_the_properties(): void
    {
        $admin = User::factory()->admin()->create();
        $property = Property::factory()->create();
        $agent = $property->agent;

        $this->actingAs($agent)->delete("/admin/users/{$agent->id}")->assertForbidden();

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertForbidden();
        $this->delete("/admin/users/{$agent->id}")->assertRedirect('/admin/users');

        $this->assertModelMissing($agent);
        $this->assertModelExists($admin);
        $this->assertSame($admin->id, $property->fresh()->agent_id);
    }

    private function newAgent(): array
    {
        return [
            'name' => 'New Agent',
            'email' => 'new@example.com',
            'phone' => '',
            'role' => 'agent',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
        ];
    }
}
