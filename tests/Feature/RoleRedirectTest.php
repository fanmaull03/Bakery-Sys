<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleRedirectTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    // Seed roles (assuming BakerySeeder or DatabaseSeeder creates roles)
    $this->artisan('db:seed', ['--class' => 'BakerySeeder']);
  }

  protected function createUserWithRole(string $roleName): User
  {
    $role = Role::where('name', $roleName)->firstOrFail();
    return User::factory()->create(['role_id' => $role->id]);
  }

  /** @test */
  public function unauthenticated_user_visiting_admin_panel_redirects_to_admin_login()
  {
    $this->get('/admin')->assertStatus(302)->assertRedirect('/admin/login');
  }

  /** @test */
  public function unauthenticated_user_visiting_kasir_panel_redirects_to_kasir_login()
  {
    $this->get('/kasir')->assertStatus(302)->assertRedirect('/kasir/login');
  }

  /** @test */
  public function unauthenticated_user_visiting_produksi_panel_redirects_to_produksi_login()
  {
    $this->get('/produksi')->assertStatus(302)->assertRedirect('/produksi/login');
  }

  /** @test */
  public function admin_visiting_admin_root_redirects_to_admin_home()
  {
    $admin = $this->createUserWithRole('Administrator');
    $this->actingAs($admin)->get('/admin')->assertRedirect('/admin/admin-home');
  }

  /** @test */
  public function admin_blocked_from_kasir_and_produksi_panels()
  {
    $admin = $this->createUserWithRole('Administrator');
    $this->actingAs($admin)->get('/kasir')->assertRedirect('/admin/admin-home');
    $this->actingAs($admin)->get('/produksi')->assertRedirect('/admin/admin-home');
  }

  /** @test */
  public function staff_produksi_blocked_from_admin_and_kasir()
  {
    $staff = $this->createUserWithRole('Staff Produksi');
    $this->actingAs($staff)->get('/admin')->assertRedirect('/produksi/dashboard');
    $this->actingAs($staff)->get('/kasir')->assertRedirect('/produksi/dashboard');
  }

  /** @test */
  public function kasir_blocked_from_admin_and_produksi()
  {
    $kasir = $this->createUserWithRole('Kasir');
    $this->actingAs($kasir)->get('/admin')->assertRedirect('/kasir');
    $this->actingAs($kasir)->get('/produksi')->assertRedirect('/kasir');
  }

  /** @test */
  public function staff_produksi_can_access_produksi_root()
  {
    $staff = $this->createUserWithRole('Staff Produksi');
    // Root panel produksi saat login seharusnya tidak 403; boleh 200 atau redirect dalam Filament.
    $this->actingAs($staff)->get('/produksi')->assertRedirect('/produksi/dashboard'); // group route converts /produksi to /produksi/dashboard
  }

  /** @test */
  public function kasir_can_access_kasir_root()
  {
    $kasir = $this->createUserWithRole('Kasir');
    $this->actingAs($kasir)->get('/kasir')->assertRedirect('/kasir/dashboard');
  }
}
