<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\PermintaanBarangDetail;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PermintaanBarangController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = PermintaanBarang::with(['user', 'details.barang', 'qcInspection']);

        // Staf Produksi can only see their own requests
        if ($user->role === 'produksi') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_permintaan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $counts = [
            'semua' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'selesai' => (clone $query)->where('status', 'selesai')->count(),
            'ditolak' => (clone $query)->where('status', 'ditolak')->count(),
            'menunggu_penerimaan' => (clone $query)->where('status', 'selesai')->where('status_handover', 'delivered')->count(),
            'menunggu_qc' => (clone $query)->where('status', 'selesai')->where('status_handover', 'received')->whereDoesntHave('qcInspection')->count(),
            'qc_selesai' => (clone $query)->where('status', 'selesai')->where('status_handover', 'received')->has('qcInspection')->count(),
        ];

        if ($request->filled('status') && in_array($request->status, ['pending', 'selesai', 'ditolak'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('handover')) {
            if ($request->handover === 'menunggu_penerimaan') {
                $query->where('status', 'selesai')->where('status_handover', 'delivered');
            } elseif ($request->handover === 'menunggu_qc') {
                $query->where('status', 'selesai')
                    ->where('status_handover', 'received')
                    ->whereDoesntHave('qcInspection');
            } elseif ($request->handover === 'qc_selesai') {
                $query->where('status', 'selesai')
                    ->where('status_handover', 'received')
                    ->has('qcInspection');
            }
        }

        $permintaans = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('permintaan_barang.index', compact('permintaans', 'counts'));
    }

    public function productionInbox(Request $request)
    {
        return redirect()->route('permintaan-barang.index', [
            'handover' => $request->input('handover', 'menunggu_penerimaan'),
        ]);
    }

    public function create()
    {
        $barangs = Barang::where('is_active', true)->get();
        return view('permintaan_barang.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $filteredItems = collect($request->input('items', []))
            ->filter(fn ($item) => !empty($item['barang_id']) || !empty($item['jumlah']))
            ->values()
            ->all();

        if (!empty($filteredItems)) {
            $request->merge(['items' => $filteredItems]);
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah' => 'required|numeric|min:0.01',
        ], [
            'items.required' => 'Minimal harus ada 1 item barang.',
            'items.*.barang_id.required' => 'Barang wajib dipilih dari daftar.',
            'items.*.barang_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'items.*.jumlah.required' => 'Jumlah barang wajib diisi.',
            'items.*.jumlah.numeric' => 'Jumlah barang harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 0.01.',
        ]);

        try {
            DB::beginTransaction();

            // Generate No Permintaan: REQ-YYYYMMDD-XXXX
            $datePrefix = 'REQ-' . date('Ymd');
            $lastReq = PermintaanBarang::where('no_permintaan', 'like', "{$datePrefix}%")
                ->lockForUpdate()
                ->orderBy('no_permintaan', 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastReq) {
                $lastNum = (int) substr($lastReq->no_permintaan, -4);
                $nextNumber = $lastNum + 1;
            }
            $noPermintaan = $datePrefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $permintaan = PermintaanBarang::create([
                'user_id' => auth()->id(),
                'no_permintaan' => $noPermintaan,
                'status' => 'pending',
                'tanggal' => now(),
            ]);

            foreach ($request->items as $item) {
                PermintaanBarangDetail::create([
                    'permintaan_id' => $permintaan->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                ]);
            }

            DB::commit();
            return redirect()->route('permintaan-barang.index')->with('success', 'Permintaan barang berhasil diajukan dengan nomor: ' . $noPermintaan);

        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal mengajukan permintaan: ' . $e->getMessage());
        }
    }

    public function show(PermintaanBarang $permintaan)
    {
        $permintaan->load([
            'user',
            'details.barang.unit',
            'details.barang.location.warehouse',
            'details.barang.batches' => function ($q) {
                $q->where('stok', '>', 0)
                  ->where('status', 'active')
                  ->orderByRaw('COALESCE(tanggal_kadaluarsa, "9999-12-31") ASC')
                  ->orderBy('tanggal_masuk', 'asc')
                  ->orderBy('id', 'asc');
            },
            'barangKeluars.barang',
            'barangKeluars.inventoryTransactions.batch',
            'barangKeluars.user',
            'qcInspection.user',
            'handedOverBy',
            'receivedBy',
        ]);

        return view('permintaan_barang.show', compact('permintaan'));
    }

    public function print(PermintaanBarang $permintaan)
    {
        $permintaan->load([
            'user',
            'details.barang.unit',
            'details.barang.location.warehouse',
            'details.barang.batches' => function ($q) {
                $q->where('stok', '>', 0)
                  ->where('status', 'active')
                  ->orderByRaw('COALESCE(tanggal_kadaluarsa, "9999-12-31") ASC')
                  ->orderBy('tanggal_masuk', 'asc')
                  ->orderBy('id', 'asc');
            },
            'barangKeluars.barang',
            'barangKeluars.inventoryTransactions.batch',
            'barangKeluars.user',
            'qcInspection.user',
            'handedOverBy',
            'receivedBy',
        ]);

        return view('permintaan_barang.print', compact('permintaan'));
    }

    public function handover(PermintaanBarang $permintaan)
    {
        abort_unless(auth()->user()->hasPermission('permintaan_barang_approve'), 403, 'Anda tidak memiliki hak akses untuk serah terima permintaan barang.');
        if ($permintaan->status !== 'selesai') {
            return back()->with('error', 'Serah terima hanya dapat dilakukan setelah permintaan disetujui dan stok dikeluarkan.');
        }

        if ($permintaan->status_handover !== 'pending') {
            return back()->with('error', 'Permintaan sudah diproses pada tahap serah terima.');
        }

        try {
            DB::transaction(function () use ($permintaan) {
                $permintaan->update([
                    'status_handover' => 'delivered',
                    'handed_over_at' => now(),
                    'handed_over_by' => auth()->id(),
                ]);

                \App\Models\AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'GUDANG_HANDOVER',
                    'module' => 'PRODUKSI_HANDOVER',
                    'record_id' => $permintaan->id,
                    'old_values' => ['status_handover' => 'pending'],
                    'new_values' => [
                        'status_handover' => 'delivered',
                        'handed_over_at' => now()->toDateTimeString(),
                        'handed_over_by' => auth()->id(),
                    ],
                    'ip_address' => request()->ip(),
                ]);
            });
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mencatat penyerahan barang: ' . $e->getMessage());
        }

        return back()->with('success', 'Serah terima Gudang berhasil dicatat. Menunggu konfirmasi Produksi.');
    }

    public function receive(Request $request, PermintaanBarang $permintaan)
    {
        if ($permintaan->status_handover !== 'delivered') {
            return back()->with('error', 'Konfirmasi penerimaan hanya dapat dilakukan setelah Gudang menyerahkan barang.');
        }

        if (!auth()->user()->hasRole('admin') && (int) $permintaan->user_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak berhak mengonfirmasi permintaan milik pengguna lain.');
        }

        $request->validate([
            'berat_terima_produksi' => 'required|numeric|min:0.01',
            'catatan' => 'nullable|string|max:255',
        ]);

        $beratKeluar = (float) $permintaan->barangKeluars->sum('jumlah');
        $beratTerima = (float) $request->berat_terima_produksi;

        try {
            DB::transaction(function () use ($permintaan, $beratTerima, $beratKeluar, $request) {
                $permintaan->update([
                    'status_handover' => 'received',
                    'received_at' => now(),
                    'received_by' => auth()->id(),
                    'berat_terima_produksi' => $beratTerima,
                ]);

                \App\Models\AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'PRODUKSI_RECEIVE',
                    'module' => 'PRODUKSI_HANDOVER',
                    'record_id' => $permintaan->id,
                    'old_values' => ['status_handover' => 'delivered'],
                    'new_values' => [
                        'status_handover' => 'received',
                        'received_at' => now()->toDateTimeString(),
                        'received_by' => auth()->id(),
                        'berat_keluar_gudang' => $beratKeluar,
                        'berat_terima_produksi' => $beratTerima,
                        'catatan' => $request->catatan,
                    ],
                    'ip_address' => request()->ip(),
                ]);
            });
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengonfirmasi penerimaan barang: ' . $e->getMessage());
        }

        return back()->with('success', 'Penerimaan barang oleh Produksi berhasil dikonfirmasi.');
    }

    public function verifyQc(Request $request, PermintaanBarang $permintaan)
    {
        if ($permintaan->status_handover !== 'received') {
            return back()->with('error', 'QC dapat dilakukan setelah barang dikonfirmasi diterima Produksi.');
        }

        if (!auth()->user()->hasRole('admin') && (int) $permintaan->user_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak berhak melakukan QC untuk permintaan milik pengguna lain.');
        }

        $request->validate([
            'berat_riil_diterima' => 'required|numeric|min:0.01',
            'suhu' => 'required|numeric',
            'status_qc' => 'required|in:pass,fail',
            'tindakan_koreksi' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:255',
        ]);

        $beratKeluar = (float) $permintaan->barangKeluars->sum('jumlah');
        $beratRiil = (float) $request->berat_riil_diterima;
        $susutKg = max(0, $beratKeluar - $beratRiil);
        $susutPersen = $beratKeluar > 0 ? ($susutKg / $beratKeluar) * 100 : 0;

        // Buat atau perbarui catatan QC Defrost
        \App\Models\QcInspection::updateOrCreate(
            [
                'reference_type' => PermintaanBarang::class,
                'reference_id' => $permintaan->id,
            ],
            [
                'user_id' => auth()->id(),
                'tipe_qc' => 'production_defrost',
                'nomor_dokumen' => 'FRM.JFD.01.10',
                'tanggal_cek' => now()->toDateString(),
                'jam_cek' => now()->format('H:i:s'),
                'kondisi_aroma' => $request->boolean('kondisi_aroma', true),
                'kondisi_tekstur' => $request->boolean('kondisi_tekstur', true),
                'kondisi_penampakan' => $request->boolean('kondisi_penampakan', true),
                'suhu' => $request->suhu,
                'berat_keluar_gudang' => $beratKeluar,
                'berat_riil_diterima' => $beratRiil,
                'susut_kg' => round($susutKg, 2),
                'susut_persen' => round($susutPersen, 2),
                'status_qc' => $request->status_qc,
                'tindakan_koreksi' => $request->tindakan_koreksi,
                'catatan' => $request->catatan,
            ]
        );

        $permintaan->update([
            'status_qc' => $request->status_qc,
        ]);

        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'QC_DEFROST_VERIFICATION',
            'module' => 'PRODUKSI',
            'record_id' => $permintaan->id,
            'new_values' => [
                'no_permintaan' => $permintaan->no_permintaan,
                'berat_keluar' => $beratKeluar,
                'berat_riil' => $beratRiil,
                'susut_kg' => round($susutKg, 2),
                'susut_persen' => round($susutPersen, 2),
                'status_qc' => $request->status_qc,
            ],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('permintaan-barang.show', $permintaan->id)
            ->with('success', 'Verifikasi QC Defrost & susut berat (FRM.JFD.01.10) berhasil disimpan!');
    }

    public function approve(Request $request, PermintaanBarang $permintaan)
    {
        abort_unless(auth()->user()->hasPermission('permintaan_barang_approve'), 403, 'Anda tidak memiliki hak akses untuk menyetujui permintaan barang.');
        if ($permintaan->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        try {
            DB::beginTransaction();

            // Update status to selesai dan langsung tandai delivered agar masuk antrean Penerimaan Produksi
            $permintaan->update([
                'status' => 'selesai',
                'status_handover' => 'delivered',
                'handed_over_at' => now(),
                'handed_over_by' => auth()->id(),
            ]);

            // Create BarangKeluar for each item (this triggers stock checks in observer)
            foreach ($permintaan->details as $detail) {
                BarangKeluar::create([
                    'permintaan_id' => $permintaan->id,
                    'barang_id' => $detail->barang_id,
                    'jumlah' => $detail->jumlah,
                    'user_id' => auth()->id(), // Staf Gudang who approves
                    'tanggal' => now(),
                ]);
            }

            DB::commit();
            return redirect()->route('permintaan-barang.show', $permintaan->id)->with('success', 'Permintaan disetujui dan stok telah dikurangi.');

        } catch (Exception $e) {
            DB::rollBack();
            // Reset status back to pending
            $permintaan->update(['status' => 'pending']);
            return redirect()->route('permintaan-barang.show', $permintaan->id)->with('error', 'Gagal menyetujui permintaan: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, PermintaanBarang $permintaan)
    {
        abort_unless(auth()->user()->hasPermission('permintaan_barang_approve'), 403, 'Anda tidak memiliki hak akses untuk menolak permintaan barang.');
        if ($permintaan->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $permintaan->update(['status' => 'ditolak']);

        return redirect()->route('permintaan-barang.show', $permintaan->id)->with('success', 'Permintaan telah ditolak.');
    }
}
