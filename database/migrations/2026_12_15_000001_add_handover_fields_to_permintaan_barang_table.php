<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaan_barang', function (Blueprint $table) {
            if (!Schema::hasColumn('permintaan_barang', 'status_handover')) {
                $table->string('status_handover')->default('pending')->after('status');
            }
            if (!Schema::hasColumn('permintaan_barang', 'handed_over_at')) {
                $table->timestamp('handed_over_at')->nullable()->after('status_handover');
            }
            if (!Schema::hasColumn('permintaan_barang', 'handed_over_by')) {
                $table->foreignId('handed_over_by')->nullable()->after('handed_over_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('permintaan_barang', 'received_at')) {
                $table->timestamp('received_at')->nullable()->after('handed_over_by');
            }
            if (!Schema::hasColumn('permintaan_barang', 'received_by')) {
                $table->foreignId('received_by')->nullable()->after('received_at')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('permintaan_barang', 'berat_terima_produksi')) {
                $table->decimal('berat_terima_produksi', 12, 2)->nullable()->after('received_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('permintaan_barang', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('permintaan_barang', 'handed_over_by')) {
                $drops[] = 'handed_over_by';
            }
            if (Schema::hasColumn('permintaan_barang', 'received_by')) {
                $drops[] = 'received_by';
            }
            foreach ($drops as $column) {
                $table->dropForeign([$column]);
            }
        });

        Schema::table('permintaan_barang', function (Blueprint $table) {
            $columns = [
                'status_handover',
                'handed_over_at',
                'handed_over_by',
                'received_at',
                'received_by',
                'berat_terima_produksi',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('permintaan_barang', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
