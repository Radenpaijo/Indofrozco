<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('locations.index') }}" class="text-slate-400 hover:text-slate-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg font-bold text-slate-900">{{ $location->code }} - {{ $location->name }}</h1>
                    <p class="text-xs text-slate-500">{{ $location->warehouse->name ?? '-' }}</p>
                </div>
            </div>
            <a href="{{ route('locations.edit', $location) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                Edit Rak
            </a>
        </div>
    </x-slot>

    <div class="py-4 max-w-6xl mx-auto px-4 sm:px-6 space-y-5">
        <!-- Ringkasan Kapasitas -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200/80 p-4">
                <div class="text-xs text-slate-500">Kapasitas Maksimal</div>
                <div class="text-lg font-bold text-slate-900 mt-1">
                    {{ $location->capacity > 0 ? number_format($location->capacity) . ' ' . $location->satuan_label : 'Tanpa Batas' }}
                </div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200/80 p-4">
                <div class="text-xs text-slate-500">Terisi Saat Ini</div>
                <div class="text-lg font-bold text-indigo-600 mt-1">
                    {{ number_format($location->used_capacity ?? 0) }} {{ $location->satuan_label }}
                </div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200/80 p-4">
                <div class="text-xs text-slate-500">Sisa Kapasitas</div>
                <div class="text-lg font-bold text-emerald-600 mt-1">
                    {{ $location->sisa_kapasitas !== null ? number_format($location->sisa_kapasitas) . ' ' . $location->satuan_label : '-' }}
                </div>
            </div>
        </div>

        <!-- Daftar Batch Aktif di Rak Ini -->
        <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Batch Aktif Tersimpan di Rak Ini</h2>
                <span class="text-xs text-slate-500">{{ $batches->count() }} batch</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase">
                            <th class="py-3 px-4">No. Batch</th>
                            <th class="py-3 px-4">Barang</th>
                            <th class="py-3 px-4">Tgl Kadaluarsa</th>
                            <th class="py-3 px-4 text-right">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($batches as $batch)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4 font-mono font-semibold text-indigo-600">{{ $batch->batch_number }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-900">{{ $batch->barang->nama_barang ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $batch->barang->kode_barang ?? '' }}</div>
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    {{ $batch->tanggal_kadaluarsa ? \Carbon\Carbon::parse($batch->tanggal_kadaluarsa)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                                    {{ number_format($batch->stok_sekarang, 2) }} {{ $batch->barang->satuan ?? '' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Tidak ada batch aktif di rak ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Barang Terdaftar di Rak Ini -->
        <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Master Barang di Rak Ini</h2>
                <span class="text-xs text-slate-500">{{ $barangs->count() }} barang</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Barang</th>
                            <th class="py-3 px-4 text-right">Stok Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($barangs as $barang)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4 font-mono font-semibold text-slate-700">{{ $barang->kode_barang }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-900">
                                    <a href="{{ route('barangs.stock-card', $barang) }}" class="hover:text-indigo-600 transition">
                                        {{ $barang->nama_barang }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                                    {{ number_format($barang->stok, 2) }} {{ $barang->satuan }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-400">Belum ada barang yang didaftarkan ke rak ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
