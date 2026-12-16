<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 min-w-0">
            <div class="flex items-center gap-3 min-w-0">
                <x-back-button :href="route('dashboard')" />
                <div class="min-w-0">
                    <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight truncate">
                        Penerimaan &amp; QC Produksi
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Konfirmasi penerimaan barang dari gudang dan pemeriksaan QC defrost</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-5">
        <!-- Search & Filter Tabs -->
        <div class="space-y-3">
            <form method="GET" action="{{ route('permintaan-barang.production-inbox') }}" class="flex gap-2">
                <input type="hidden" name="handover" value="{{ $activeTab }}">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari no. permintaan / pemohon..."
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:border-slate-400 focus:ring-0">
                </div>
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition shrink-0">
                    Cari
                </button>
            </form>

            <!-- 3 Tab Fokus Produksi -->
            @php
                $searchParam = request('search') ? ['search' => request('search')] : [];
            @endphp
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('permintaan-barang.production-inbox', array_merge($searchParam, ['handover' => 'menunggu_penerimaan'])) }}"
                    class="px-3.5 py-2 rounded-xl font-semibold transition {{ $activeTab === 'menunggu_penerimaan' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    Menunggu Penerimaan ({{ $counts['menunggu_penerimaan'] }})
                </a>
                <a href="{{ route('permintaan-barang.production-inbox', array_merge($searchParam, ['handover' => 'menunggu_qc'])) }}"
                    class="px-3.5 py-2 rounded-xl font-semibold transition {{ $activeTab === 'menunggu_qc' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    Menunggu QC Defrost ({{ $counts['menunggu_qc'] }})
                </a>
                <a href="{{ route('permintaan-barang.production-inbox', array_merge($searchParam, ['handover' => 'qc_selesai'])) }}"
                    class="px-3.5 py-2 rounded-xl font-semibold transition {{ $activeTab === 'qc_selesai' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                    QC Selesai ({{ $counts['qc_selesai'] }})
                </a>
            </div>
        </div>

        <!-- Daftar Antrean -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            @if($permintaans->isEmpty())
                <div class="p-10 text-center text-sm text-slate-400">
                    @if($activeTab === 'menunggu_penerimaan')
                        Tidak ada barang dari gudang yang menunggu konfirmasi penerimaan.
                    @elseif($activeTab === 'menunggu_qc')
                        Tidak ada barang yang menunggu verifikasi QC defrost.
                    @else
                        Belum ada data QC defrost yang selesai.
                    @endif
                </div>
            @else
                <!-- Mobile View -->
                <div class="md:hidden divide-y divide-slate-100">
                    @foreach($permintaans as $permintaan)
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-mono font-bold text-slate-900 text-sm block">{{ $permintaan->no_permintaan }}</span>
                                    <span class="text-slate-500">{{ \Carbon\Carbon::parse($permintaan->handed_over_at ?? $permintaan->tanggal)->format('d M Y, H:i') }}</span>
                                </div>
                                @if($permintaan->status_handover === 'delivered')
                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold">Menunggu Terima</span>
                                @elseif(!$permintaan->qcInspection)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200 font-semibold">Menunggu QC</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200 font-semibold">QC Selesai</span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between text-slate-600">
                                <span>{{ $permintaan->user->name ?? '-' }} &bull; {{ $permintaan->details->count() }} Macam</span>
                                <a href="{{ route('permintaan-barang.show', $permintaan->id) }}"
                                    class="px-3 py-1.5 bg-slate-900 text-white font-semibold rounded-lg">
                                    @if($permintaan->status_handover === 'delivered')
                                        Konfirmasi Terima
                                    @elseif(!$permintaan->qcInspection)
                                        Isi QC Defrost
                                    @else
                                        Detail
                                    @endif
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">No. Permintaan</th>
                                <th class="py-3.5 px-5">Tanggal Diserahkan</th>
                                <th class="py-3.5 px-5">Pemohon</th>
                                <th class="py-3.5 px-5">Item</th>
                                <th class="py-3.5 px-5">Status</th>
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($permintaans as $permintaan)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3.5 px-5 font-mono font-bold text-slate-900">{{ $permintaan->no_permintaan }}</td>
                                    <td class="py-3.5 px-5 text-slate-600 text-xs">
                                        {{ \Carbon\Carbon::parse($permintaan->handed_over_at ?? $permintaan->tanggal)->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-700">{{ $permintaan->user->name ?? '-' }}</td>
                                    <td class="py-3.5 px-5 text-slate-600">{{ $permintaan->details->count() }} Macam</td>
                                    <td class="py-3.5 px-5 text-xs">
                                        @if($permintaan->status_handover === 'delivered')
                                            <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-semibold">Menunggu Konfirmasi Terima</span>
                                        @elseif(!$permintaan->qcInspection)
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 font-semibold">Menunggu QC Defrost</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 font-semibold">
                                                QC Selesai ({{ strtoupper($permintaan->qcInspection->status_qc ?? 'PASS') }})
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        <a href="{{ route('permintaan-barang.show', $permintaan->id) }}"
                                            class="inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-lg transition {{ $permintaan->status_handover === 'delivered' || !$permintaan->qcInspection ? 'bg-slate-900 hover:bg-slate-800 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                                            @if($permintaan->status_handover === 'delivered')
                                                Konfirmasi Terima
                                            @elseif(!$permintaan->qcInspection)
                                                Isi QC Defrost
                                            @else
                                                Detail
                                            @endif
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($permintaans->hasPages())
                    <div class="px-5 py-3.5 border-t border-slate-100">
                        {{ $permintaans->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
