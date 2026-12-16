<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertViewIs('dashboard');
    }

    public function test_gudang_sees_gudang_dashboard(): void
    {
        $gudang = User::factory()->create(['role' => 'gudang']);
        $this->actingAs($gudang)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertViewIs('dashboards.gudang')
            ->assertSee('Dashboard Gudang');
    }

    public function test_purchasing_sees_purchasing_dashboard(): void
    {
        $purchasing = User::factory()->create(['role' => 'purchasing']);
        $this->actingAs($purchasing)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertViewIs('dashboards.purchasing')
            ->assertSee('Dashboard Purchasing');
    }

    public function test_produksi_sees_produksi_dashboard(): void
    {
        $produksi = User::factory()->create(['role' => 'produksi']);
        $this->actingAs($produksi)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertViewIs('dashboards.produksi')
            ->assertSee('Dashboard Produksi');
    }
}
