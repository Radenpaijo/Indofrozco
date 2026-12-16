<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionHandoverTest extends TestCase
{
    use RefreshDatabase;

    public function test_gudang_handover_and_produksi_receive_flow(): void
    {
        $gudang = User::factory()->create(['role' => 'gudang']);
        $produksi = User::factory()->create(['role' => 'produksi']);

        $permintaan = PermintaanBarang::create([
            'user_id' => $produksi->id,
            'no_permintaan' => 'REQ-TEST-HANDOVER',
            'tanggal' => now(),
            'status' => 'selesai',
            'status_handover' => 'pending',
        ]);

        $handover = $this->actingAs($gudang)
            ->post(route('permintaan-barang.handover', $permintaan));
        $handover->assertSessionHas('success');
        $this->assertEquals('delivered', $permintaan->fresh()->status_handover);

        $receive = $this->actingAs($produksi)->post(route('permintaan-barang.receive', $permintaan), [
            'berat_terima_produksi' => 25.50,
            'catatan' => 'Diterima lengkap',
        ]);
        $receive->assertSessionHas('success');

        $permintaan->refresh();
        $this->assertEquals('received', $permintaan->status_handover);
        $this->assertEquals(25.50, (float) $permintaan->berat_terima_produksi);
        $this->assertEquals($produksi->id, $permintaan->received_by);
    }

    public function test_produksi_cannot_receive_before_gudang_handover(): void
    {
        $produksi = User::factory()->create(['role' => 'produksi']);
        $permintaan = PermintaanBarang::create([
            'user_id' => $produksi->id,
            'no_permintaan' => 'REQ-TEST-PENDING',
            'tanggal' => now(),
            'status' => 'selesai',
            'status_handover' => 'pending',
        ]);

        $response = $this->actingAs($produksi)->post(route('permintaan-barang.receive', $permintaan), [
            'berat_terima_produksi' => 10,
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals('pending', $permintaan->fresh()->status_handover);
    }

    public function test_qc_requires_production_receipt_confirmation(): void
    {
        $produksi = User::factory()->create(['role' => 'produksi']);
        $permintaan = PermintaanBarang::create([
            'user_id' => $produksi->id,
            'no_permintaan' => 'REQ-TEST-QC',
            'tanggal' => now(),
            'status' => 'selesai',
            'status_handover' => 'delivered',
        ]);

        $response = $this->actingAs($produksi)->post(route('permintaan-barang.verify-qc', $permintaan), [
            'berat_riil_diterima' => 10,
            'suhu' => -5,
            'status_qc' => 'pass',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('qc_inspections', ['reference_id' => $permintaan->id]);
    }
}
