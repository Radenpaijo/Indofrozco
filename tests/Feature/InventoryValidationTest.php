<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Category;
use App\Models\InventoryBatch;
use App\Models\Location;
use App\Models\PermintaanPembelian;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryValidationTest extends TestCase
{
    use RefreshDatabase;

    private array $fixtures = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->fixtures['admin'] = User::factory()->create(['role' => 'admin']);
        $this->fixtures['gudang'] = User::factory()->create(['role' => 'gudang']);
        $this->fixtures['purchasing'] = User::factory()->create(['role' => 'purchasing']);
        $this->fixtures['produksi'] = User::factory()->create(['role' => 'produksi']);

        $category = Category::create([
            'code' => Category::buatKodeOtomatis(),
            'name' => 'Frozen',
            'status' => 'active',
        ]);
        $unit = Unit::create([
            'code' => Unit::buatKodeOtomatis(),
            'name' => 'Kilogram',
            'status' => 'active',
        ]);
        $warehouseType = WarehouseType::create([
            'code' => WarehouseType::buatKodeOtomatis(),
            'name' => 'Cold Storage',
            'status' => 'active',
        ]);
        $warehouse = Warehouse::create([
            'code' => Warehouse::buatKodeOtomatis(),
            'name' => 'Gudang Utama',
            'warehouse_type_id' => $warehouseType->id,
            'status' => 'active',
        ]);
        $locationA = Location::create([
            'warehouse_id' => $warehouse->id,
            'code' => 'RAK-A',
            'name' => 'Rak A',
            'capacity' => 1000,
            'status' => 'active',
        ]);
        $locationB = Location::create([
            'warehouse_id' => $warehouse->id,
            'code' => 'RAK-B',
            'name' => 'Rak B',
            'capacity' => 1000,
            'status' => 'active',
        ]);
        $supplier = Supplier::create([
            'nama_supplier' => 'Supplier Test',
            'kontak' => '08123456789',
            'email' => 'supplier@example.test',
            'alamat' => 'Test',
            'is_active' => true,
        ]);
        $barang = Barang::create([
            'kode_barang' => Barang::buatKodeOtomatis(),
            'nama_barang' => 'Udang Test',
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'location_id' => $locationA->id,
            'lokasi_gudang' => $warehouse->name,
            'kode_rak' => $locationA->code,
            'satuan' => 'Kg',
            'stok' => 0,
            'stok_minimum' => 10,
            'is_active' => true,
        ]);

        $this->fixtures = array_merge($this->fixtures, compact(
            'category',
            'unit',
            'warehouse',
            'locationA',
            'locationB',
            'supplier',
            'barang'
        ));
    }

    public function test_receiving_cannot_exceed_purchase_order_quantity(): void
    {
        $this->actingAs($this->fixtures['gudang'])->post(route('permintaan-pembelian.store'), [
            'items' => [['barang_id' => $this->fixtures['barang']->id, 'jumlah' => 100]],
        ]);
        $pr = PermintaanPembelian::first();

        $this->actingAs($this->fixtures['purchasing'])->post(route('purchase-orders.store'), [
            'pp_id' => $pr->id,
            'supplier_id' => $this->fixtures['supplier']->id,
            'pajak_persen' => 0,
            'diskon' => 0,
            'items' => [[
                'barang_id' => $this->fixtures['barang']->id,
                'jumlah' => 100,
                'harga_satuan' => 10000,
            ]],
        ]);
        $po = PurchaseOrder::first();

        $response = $this->actingAs($this->fixtures['gudang'])->post(route('barang-masuk.store'), [
            'po_id' => $po->id,
            'no_surat_jalan' => 'SJ-OVER',
            'tanggal' => now()->toDateString(),
            'items' => [[
                'barang_id' => $this->fixtures['barang']->id,
                'jumlah' => 101,
            ]],
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('barang_masuk', ['no_surat_jalan' => 'SJ-OVER']);
        $this->assertEquals(0, $this->fixtures['barang']->fresh()->stok);
    }

    public function test_purchase_order_cannot_exceed_purchase_request_quantity(): void
    {
        $this->actingAs($this->fixtures['gudang'])->post(route('permintaan-pembelian.store'), [
            'items' => [['barang_id' => $this->fixtures['barang']->id, 'jumlah' => 10]],
        ]);
        $pr = PermintaanPembelian::first();

        $response = $this->actingAs($this->fixtures['purchasing'])->post(route('purchase-orders.store'), [
            'pp_id' => $pr->id,
            'supplier_id' => $this->fixtures['supplier']->id,
            'pajak_persen' => 0,
            'diskon' => 0,
            'items' => [[
                'barang_id' => $this->fixtures['barang']->id,
                'jumlah' => 11,
                'harga_satuan' => 10000,
            ]],
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('purchase_orders', ['pp_id' => $pr->id]);
        $this->assertEquals('pending', $pr->fresh()->status);
    }

    public function test_mutation_rejects_batch_from_wrong_source_location(): void
    {
        $batch = InventoryBatch::create([
            'barang_id' => $this->fixtures['barang']->id,
            'location_id' => $this->fixtures['locationA']->id,
            'batch_number' => 'TEST-BATCH-1',
            'tanggal_masuk' => now()->toDateString(),
            'stok' => 50,
            'stok_awal' => 50,
            'stok_sekarang' => 50,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->fixtures['gudang'])->post(route('stock-mutations.store'), [
            'tanggal' => now()->toDateString(),
            'items' => [[
                'barang_id' => $this->fixtures['barang']->id,
                'batch_id' => $batch->id,
                'lokasi_asal_id' => $this->fixtures['locationB']->id,
                'lokasi_tujuan_id' => $this->fixtures['locationA']->id,
                'jumlah' => 10,
                'alasan' => 'Validasi lokasi',
            ]],
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(50, (float) $batch->fresh()->stok);
    }

    public function test_batch_adjustment_cannot_make_batch_negative(): void
    {
        $batch = InventoryBatch::create([
            'barang_id' => $this->fixtures['barang']->id,
            'location_id' => $this->fixtures['locationA']->id,
            'batch_number' => 'TEST-BATCH-2',
            'tanggal_masuk' => now()->toDateString(),
            'stok' => 5,
            'stok_awal' => 5,
            'stok_sekarang' => 5,
            'status' => 'active',
        ]);
        $this->fixtures['barang']->update(['stok' => 5]);

        $response = $this->actingAs($this->fixtures['gudang'])->post(route('stock-adjustments.store'), [
            'tanggal' => now()->toDateString(),
            'items' => [[
                'barang_id' => $this->fixtures['barang']->id,
                'batch_id' => $batch->id,
                'stok_adjustment' => -6,
                'alasan' => 'Pengujian batas negatif',
            ]],
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(5, (float) $batch->fresh()->stok);
        $this->assertEquals(5, $this->fixtures['barang']->fresh()->stok);
    }
}
