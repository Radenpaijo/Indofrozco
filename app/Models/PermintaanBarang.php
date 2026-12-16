<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanBarang extends Model
{
    protected $table = 'permintaan_barang';

    protected $fillable = [
        'user_id',
        'no_permintaan',
        'tanggal',
        'status',
        'status_qc',
        'status_handover',
        'handed_over_at',
        'handed_over_by',
        'received_at',
        'received_by',
        'berat_terima_produksi',
    ];

    protected $casts = [
        'handed_over_at' => 'datetime',
        'received_at' => 'datetime',
        'berat_terima_produksi' => 'decimal:2',
    ];

    public function qcInspection()
    {
        return $this->morphOne(QcInspection::class, 'reference');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(PermintaanBarangDetail::class, 'permintaan_id');
    }

    public function barangKeluars()
    {
        return $this->hasMany(BarangKeluar::class, 'permintaan_id');
    }

    public function handedOverBy()
    {
        return $this->belongsTo(User::class, 'handed_over_by');
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
