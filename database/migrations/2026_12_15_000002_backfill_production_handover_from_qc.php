<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('permintaan_barang') || !Schema::hasTable('qc_inspections')) {
            return;
        }

        $records = DB::table('permintaan_barang')
            ->join('qc_inspections', function ($join) {
                $join->on('qc_inspections.reference_id', '=', 'permintaan_barang.id')
                    ->where('qc_inspections.reference_type', '=', 'App\\Models\\PermintaanBarang');
            })
            ->where('permintaan_barang.status', 'selesai')
            ->where('permintaan_barang.status_handover', 'pending')
            ->select(
                'permintaan_barang.id',
                'qc_inspections.user_id',
                'qc_inspections.tanggal_cek',
                'qc_inspections.jam_cek',
                'qc_inspections.berat_riil_diterima'
            )
            ->get();

        foreach ($records as $record) {
            $receivedAt = $record->tanggal_cek
                ? $record->tanggal_cek . ' ' . ($record->jam_cek ?? '00:00:00')
                : now();

            DB::table('permintaan_barang')
                ->where('id', $record->id)
                ->update([
                    'status_handover' => 'received',
                    'received_at' => $receivedAt,
                    'received_by' => $record->user_id,
                    'berat_terima_produksi' => $record->berat_riil_diterima,
                ]);
        }
    }

    public function down(): void
    {
        DB::table('permintaan_barang')
            ->where('status_handover', 'received')
            ->update([
                'status_handover' => 'pending',
                'received_at' => null,
                'received_by' => null,
                'berat_terima_produksi' => null,
            ]);
    }
};
