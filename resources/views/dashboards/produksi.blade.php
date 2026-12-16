<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight">Dashboard Produksi</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
            <a href="{{ route('permintaan-barang.create') }}"
                class="h-9 inline-flex items-center px-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition-colors shrink-0">
                + Ajukan Permintaan
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        <!-- KPI Produksi -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('permintaan-barang.index', ['status' => 'pending']) }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">Menunggu Gudang</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($produksiKpis['pending']) }}</p>
                <p class="text-xs text-slate-500 mt-1">Pengajuan pending</p>
            </a>

            <a href="{{ route('permintaan-barang.index', ['handover' => 'menunggu_penerimaan']) }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">Menunggu Penerimaan</span>
                <p class="text-2xl font-bold {{ $produksiKpis['menunggu_penerimaan'] > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1.5">{{ number_format($produksiKpis['menunggu_penerimaan']) }}</p>
                <p class="text-xs text-slate-500 mt-1">Perlu konfirmasi terima</p>
            </a>

            <a href="{{ route('permintaan-barang.index', ['handover' => 'menunggu_qc']) }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">Menunggu QC Defrost</span>
                <p class="text-2xl font-bold {{ $produksiKpis['menunggu_qc'] > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1.5">{{ number_format($produksiKpis['menunggu_qc']) }}</p>
                <p class="text-xs text-slate-500 mt-1">Perlu cek QC defrost</p>
            </a>

            <a href="{{ route('permintaan-barang.index', ['handover' => 'qc_selesai']) }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">QC Selesai</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($produksiKpis['qc_selesai']) }}</p>
                <p class="text-xs text-slate-500 mt-1">Siap proses produksi</p>
            </a>
        </div>

        <!-- Daftar Pengajuan Terbaru -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">Pengajuan Permintaan Barang Terbaru</h3>
                <a href="{{ route('permintaan-barang.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Lihat Semua</a>
            </div>

            @if($myRequests->isEmpty())
                <div class="p-8 text-center text-sm text-slate-400">Belum ada pengajuan permintaan barang.</div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($myRequests as $req)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50/60">
                            <div class="min-w-0">
                                <span class="font-mono font-semibold text-sm text-slate-900 block">{{ $req->no_permintaan }}</span>
                                <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($req->tanggal)->format('d M Y, H:i') }} &bull; {{ $req->details->count() }} Macam</span>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                @if($req->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Pending</span>
                                @elseif($req->status === 'ditolak')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">Ditolak</span>
                                @elseif($req->status_handover === 'delivered')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Konfirmasi Terima</span>
                                @elseif(!$req->qcInspection)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Menunggu QC</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                                @endif
                                <a href="{{ route('permintaan-barang.show', $req->id) }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg">Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
