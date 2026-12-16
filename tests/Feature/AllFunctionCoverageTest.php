<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Unit;
use App\Models\WarehouseType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllFunctionCoverageTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Admin Coverage',
            'email' => 'admin.coverage@indofroz.test',
            'role' => 'admin',
        ]);
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('barangs.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_open_all_primary_index_pages(): void
    {
        $urls = [
            '/dashboard',
            '/categories',
            '/units',
            '/warehouse-types',
            '/warehouses',
            '/locations',
            '/barangs',
            '/suppliers',
            '/permintaan-pembelian',
            '/purchase-orders',
            '/barang-masuk',
            '/barang-keluar',
            '/permintaan-barang',
            '/stock-opnames',
            '/stock-adjustments',
            '/stock-mutations',
            '/audit-logs',
            '/users',
            '/reports',
            '/profile',
            '/shortcuts',
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->admin)
                ->get($url)
                ->assertStatus(200);
        }
    }

    public function test_admin_can_open_all_primary_create_pages(): void
    {
        $urls = [
            '/categories/create',
            '/units/create',
            '/warehouse-types/create',
            '/warehouses/create',
            '/locations/create',
            '/barangs/create',
            '/suppliers/create',
            '/permintaan-pembelian/create',
            '/purchase-orders/create',
            '/barang-masuk/create',
            '/barang-keluar/create',
            '/permintaan-barang/create',
            '/stock-opnames/create',
            '/stock-adjustments/create',
            '/stock-mutations/create',
            '/users/create',
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->admin)
                ->get($url)
                ->assertStatus(200);
        }
    }

    public function test_category_validation_and_crud(): void
    {
        $create = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => 'Kategori TC',
            'status' => 'active',
            'description' => 'Kategori pengujian',
        ]);
        $create->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Kategori TC')->firstOrFail();

        $update = $this->actingAs($this->admin)->put(route('categories.update', $category), [
            'name' => 'Kategori TC Edit',
            'status' => 'inactive',
            'description' => 'Edit pengujian',
        ]);
        $update->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Kategori TC Edit']);

        $this->actingAs($this->admin)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_unit_validation_and_crud(): void
    {
        $create = $this->actingAs($this->admin)->post(route('units.store'), [
            'name' => 'TC Unit',
            'status' => 'active',
            'description' => 'Satuan pengujian',
        ]);
        $create->assertRedirect(route('units.index'));

        $unit = Unit::where('name', 'TC Unit')->firstOrFail();

        $this->actingAs($this->admin)->put(route('units.update', $unit), [
            'name' => 'TC Unit Edit',
            'status' => 'inactive',
            'description' => 'Edit satuan',
        ])->assertRedirect(route('units.index'));

        $this->actingAs($this->admin)
            ->delete(route('units.destroy', $unit))
            ->assertRedirect();
        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
    }

    public function test_warehouse_type_validation_and_crud(): void
    {
        $create = $this->actingAs($this->admin)->post(route('warehouse-types.store'), [
            'name' => 'TC Warehouse Type',
            'status' => 'active',
            'description' => 'Tipe pengujian',
        ]);
        $create->assertRedirect(route('warehouse-types.index'));

        $type = WarehouseType::where('name', 'TC Warehouse Type')->firstOrFail();

        $this->actingAs($this->admin)->put(route('warehouse-types.update', $type), [
            'name' => 'TC Warehouse Type Edit',
            'status' => 'inactive',
            'description' => 'Edit tipe',
        ])->assertRedirect(route('warehouse-types.index'));

        $this->actingAs($this->admin)
            ->delete(route('warehouse-types.destroy', $type))
            ->assertRedirect();
        $this->assertDatabaseMissing('warehouse_types', ['id' => $type->id]);
    }

    public function test_print_templates_use_standard_format_and_ibm_plex_fonts(): void
    {
        $barang = \App\Models\Barang::create([
            'kode_barang' => 'TC-PRINT-001',
            'nama_barang' => 'Barang Print',
            'satuan' => 'Kg',
            'stok' => 0,
            'stok_minimum' => 0,
            'is_active' => true,
        ]);

        $stockCard = $this->actingAs($this->admin)
            ->get(route('barangs.stock-card.print', $barang));
        $stockCard->assertStatus(200);
        $stockCard->assertSee('KARTU STOK BARANG');
        $stockCard->assertSee('IBM Plex Sans');
        $stockCard->assertSee('IBM Plex Mono');

        $report = $this->actingAs($this->admin)
            ->get(route('reports.print', [
                'type' => 'gudang',
                'start_date' => now()->subMonth()->toDateString(),
                'end_date' => now()->toDateString(),
            ]));
        $report->assertStatus(200);
        $report->assertSee('PT. INDOFROZ PANGAN NUSA');
        $report->assertSee('IBM Plex Sans');
        $report->assertSee('IBM Plex Mono');
    }

    public function test_report_export_returns_csv_for_all_types(): void
    {
        foreach (['gudang', 'pembelian', 'produksi'] as $type) {
            $response = $this->actingAs($this->admin)->get(route('reports.export', [
                'type' => $type,
                'start_date' => now()->subMonth()->toDateString(),
                'end_date' => now()->toDateString(),
            ]));

            $response->assertStatus(200);
            $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        }
    }

    public function test_profile_and_user_management_routes_are_accessible(): void
    {
        $this->actingAs($this->admin)->get(route('profile.edit'))->assertStatus(200);

        $create = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'User TC',
            'email' => 'user.tc@indofroz.test',
            'role' => 'gudang',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'permissions' => [],
        ]);
        $create->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'user.tc@indofroz.test', 'role' => 'gudang']);
    }

    public function test_role_restrictions_reject_unauthorized_role_for_write_routes(): void
    {
        $produksi = User::factory()->create(['role' => 'produksi']);
        $gudang = User::factory()->create(['role' => 'gudang']);

        $this->actingAs($produksi)
            ->post(route('barang-masuk.store'), [])
            ->assertStatus(403);

        $this->actingAs($gudang)
            ->post(route('purchase-orders.store'), [])
            ->assertStatus(403);
    }
}
