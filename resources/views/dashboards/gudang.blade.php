<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight">Dashboard Gudang</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-5">
        <!-- KPI Gudang -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">Total Jenis Barang</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($totalItems) }}</p>
                <p class="text-xs text-slate-500 mt-1.5">Total stok fisik: <span class="font-semibold text-slate-700">{{ number_format($totalStockQty) }}</span></p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">Stok Perlu Restock</span>
                <p class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1.5">{{ number_format($lowStockCount) }}</p>
                <p class="text-xs mt-1.5 {{ $lowStockCount > 0 ? 'text-rose-600 font-medium' : 'text-slate-500' }}">
                    {{ $lowStockCount > 0 ? 'Di bawah batas minimum' : 'Semua stok aman' }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">Barang Masuk (30 Hari)</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($incoming30dQty) }}</p>
                <p class="text-xs text-slate-500 mt-1.5">{{ number_format($incoming30dCount) }} transaksi masuk</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">Barang Keluar (30 Hari)</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($outgoing30dQty) }}</p>
                <p class="text-xs text-slate-500 mt-1.5">{{ number_format($outgoing30dCount) }} transaksi keluar</p>
            </div>
        </div>

        <!-- Antrean Tugas Gudang -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('permintaan-barang.index', ['status' => 'pending']) }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">Permintaan Barang Pending</span>
                <p class="text-2xl font-bold {{ $pendingProdRequests > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1.5">{{ number_format($pendingProdRequests) }}</p>
                <p class="text-xs text-slate-500 mt-1">Perlu disetujui &amp; dirilis</p>
            </a>

            <a href="{{ route('purchase-orders.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">PO Siap Diterima</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($activePOs) }}</p>
                <p class="text-xs text-slate-500 mt-1">Pesanan pembelian aktif</p>
            </a>

            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">QC Penerimaan (Bulan Ini)</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ $qcInboundPass }} / {{ $qcInboundTotal }}</p>
                <p class="text-xs text-slate-500 mt-1">Lolos QC inbound</p>
            </div>
        </div>

        <!-- Daftar Batch Prioritas Keluar -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100">
                <h3 class="font-semibold text-slate-800 text-sm">Daftar Batch (Prioritas Keluar)</h3>
            </div>
            @if($fefoExpiringBatches->isEmpty())
                <div class="p-8 text-center text-sm text-slate-400">Tidak ada batch aktif yang mendekati kadaluarsa.</div>
            @else
                <div class="divide-y divide-slate-100 text-sm">
                    @foreach($fefoExpiringBatches as $batch)
                        <div class="px-5 py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <span class="font-semibold text-slate-900 block truncate">{{ $batch->barang->nama_barang ?? '-' }}</span>
                                <span class="text-xs font-mono text-slate-500">#{{ $batch->batch_number }} &bull; ED {{ \Carbon\Carbon::parse($batch->tanggal_kadaluarsa)->format('d M Y') }}</span>
                            </div>
                            <span class="font-mono font-semibold text-slate-800 shrink-0">{{ number_format($batch->sisa_stok, 2) }} {{ $batch->barang->satuan ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
