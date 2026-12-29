<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminAuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_footer_name_links_to_superadmin_sign_in(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('superadmin.login'))
            ->assertSee('DALE QUIST');
    }

    public function test_login_pages_prefill_the_configured_email_addresses(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('value="admin@doctorsroom.com"', false);

        $this->get(route('superadmin.login'))
            ->assertOk()
            ->assertSee('value="crepindale@gmail.com"', false);
    }

    public function test_admin_can_sign_in_to_admin_portal(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'test-password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post(route('admin.authenticate'), [
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_superadmin_can_sign_in_to_superadmin_portal(): void
    {
        $superadmin = User::factory()->create([
            'email' => 'superadmin@example.test',
            'password' => 'test-password',
            'role' => User::ROLE_SUPERADMIN,
        ]);

        $this->post(route('superadmin.authenticate'), [
            'email' => 'superadmin@example.test',
            'password' => 'test-password',
        ])
            ->assertRedirect(route('superadmin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($superadmin);
    }

    public function test_admin_login_rejects_superadmin_credentials(): void
    {
        User::factory()->create([
            'email' => 'superadmin@example.test',
            'password' => 'test-password',
            'role' => User::ROLE_SUPERADMIN,
        ]);

        $this->post(route('admin.authenticate'), [
            'email' => 'superadmin@example.test',
            'password' => 'test-password',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_portal_pages_redirect_guests_to_the_matching_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('superadmin.dashboard'))
            ->assertRedirect(route('superadmin.login'));
    }

    public function test_admin_login_rejects_repeated_attempts(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post(route('admin.authenticate'), [
                'email' => 'unknown@example.test',
                'password' => 'wrong-password',
            ]);
        }

        $this->post(route('admin.authenticate'), [
            'email' => 'unknown@example.test',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_regular_user_is_forbidden_from_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
