<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight">Dashboard Purchasing</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
            <a href="{{ route('purchase-orders.create') }}"
                class="h-9 inline-flex items-center px-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition-colors shrink-0">
                + Buat PO Baru
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        <!-- KPI Purchasing -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="{{ route('permintaan-pembelian.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">Pengajuan Beli (PR) Pending</span>
                <p class="text-2xl font-bold {{ $pendingPRs > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1.5">{{ number_format($pendingPRs) }}</p>
                <p class="text-xs text-slate-500 mt-1">Menunggu diproses ke PO</p>
            </a>

            <a href="{{ route('purchase-orders.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition">
                <span class="text-xs font-medium text-slate-500">PO Aktif</span>
                <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ number_format($activePOs) }}</p>
                <p class="text-xs text-slate-500 mt-1">Dikirim / Diterima Sebagian</p>
            </a>

            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">Nilai PO Aktif</span>
                <p class="text-xl font-bold text-slate-900 font-mono mt-1.5">Rp {{ number_format($activePOValue, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Total komitmen berjalan</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                <span class="text-xs font-medium text-slate-500">Stok Perlu Restock</span>
                <p class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1.5">{{ number_format($lowStockCount) }}</p>
                <p class="text-xs text-slate-500 mt-1">Di bawah batas minimum</p>
            </div>
        </div>

        <!-- Stok Prioritas Restock -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-800 text-sm">Overview Stok Barang (Prioritas Menipis)</h3>
                <a href="{{ route('barangs.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Lihat Semua</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse($stockOverviewItems as $item)
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <span class="font-semibold text-slate-900 block truncate">{{ $item->nama_barang }}</span>
                            <span class="text-xs font-mono text-slate-500">{{ $item->kode_barang }} &bull; Min: {{ $item->stok_minimum }} {{ $item->satuan }}</span>
                        </div>
                        <span class="font-mono font-semibold {{ $item->stok <= $item->stok_minimum ? 'text-rose-600' : 'text-slate-800' }} shrink-0">
                            {{ number_format($item->stok, 2) }} {{ $item->satuan }}
                        </span>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-400">Belum ada data barang.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
