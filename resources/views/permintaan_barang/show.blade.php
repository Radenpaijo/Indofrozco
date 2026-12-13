<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 min-w-0">
            <div class="flex items-center gap-3 min-w-0">
                <x-back-button />
                <div class="min-w-0">
                    <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight truncate">
                        {{ $permintaan->no_permintaan }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Detail Permintaan Barang Gudang</p>
                </div>
            </div>

            <a href="{{ route('permintaan-barang.print', $permintaan->id) }}" target="_blank"
                class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition shrink-0">
                <svg class="h-4 w-4 mr-1.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Bukti
            </a>
        </div>
    </x-slot>

    <div class="w-full space-y-5">

        <!-- Ringkasan Pengajuan -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-8 flex-1">
                    <div>
                        <span class="text-xs text-slate-500 block">Nomor Pengajuan</span>
                        <span class="text-sm font-bold text-slate-900 font-mono mt-0.5 block">{{ $permintaan->no_permintaan }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Tanggal Pengajuan</span>
                        <span class="text-sm font-semibold text-slate-800 mt-0.5 block">{{ \Carbon\Carbon::parse($permintaan->tanggal)->format('d F Y, H:i') }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Diajukan Oleh</span>
                        <span class="text-sm font-semibold text-slate-800 mt-0.5 block">{{ $permintaan->user->name ?? '-' }} <span class="text-xs font-normal text-slate-500">(Produksi)</span></span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-lg border {{ $permintaan->status === 'ditolak' ? 'bg-rose-50 text-rose-700 border-rose-200' : ($permintaan->status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                        {{ ucfirst($permintaan->status) }}
                    </span>

                    @if($permintaan->status === 'pending' && auth()->user()->hasRole(['admin', 'gudang']))
                        <!-- Reject Modal -->
                        <div x-data="{ open: false }">
                            <button type="button" @click="open = true" class="inline-flex items-center px-3.5 py-2 border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-semibold rounded-xl transition-colors">
                                Tolak
                            </button>
                            <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="open = false">
                                <div x-show="open" x-transition.scale @click.outside="open = false" class="w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                                        <h3 class="text-base font-semibold text-slate-900">Konfirmasi Penolakan</h3>
                                        <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                                    </div>
                                    <div class="px-6 py-5">
                                        <p class="text-sm text-slate-600">Apakah Anda yakin ingin <span class="font-semibold text-rose-600">menolak</span> permintaan {{ $permintaan->no_permintaan }}?</p>
                                    </div>
                                    <div class="flex justify-end gap-2.5 border-t border-slate-100 bg-slate-50 px-6 py-4 rounded-b-xl">
                                        <button type="button" @click="open = false" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">Batal</button>
                                        <form method="POST" action="{{ route('permintaan-barang.reject', $permintaan->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">Ya, Tolak</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Approve Modal -->
                        <div x-data="{ open: false }">
                            <button type="button" @click="open = true" class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition-colors">
                                Setujui &amp; Rilis Stok
                            </button>
                            <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="open = false">
                                <div x-show="open" x-transition.scale @click.outside="open = false" class="w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                                        <h3 class="text-base font-semibold text-slate-900">Konfirmasi Persetujuan</h3>
                                        <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                                    </div>
                                    <div class="px-6 py-5">
                                        <p class="text-sm text-slate-600">Apakah Anda yakin ingin menyetujui permintaan ini? Persetujuan akan otomatis memotong stok fisik.</p>
                                    </div>
                                    <div class="flex justify-end gap-2.5 border-t border-slate-100 bg-slate-50 px-6 py-4 rounded-b-xl">
                                        <button type="button" @click="open = false" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">Batal</button>
                                        <form method="POST" action="{{ route('permintaan-barang.approve', $permintaan->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">Ya, Setujui &amp; Rilis</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Daftar Item & Alokasi Batch FEFO -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">Daftar Item &amp; Batch Terpilih</h3>
                <span class="text-xs text-slate-400">{{ $permintaan->details->count() }} item</span>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach($permintaan->details as $detail)
                    @php
                        $barang = $detail->barang;
                        $batches = $barang->batches ?? collect();
                        $remaining = $detail->jumlah;
                        $fefoPicks = [];
                        foreach ($batches as $b) {
                            if ($remaining <= 0) break;
                            $take = min((float)$b->stok, $remaining);
                            $fefoPicks[] = [
                                'lot' => $b->batch_number,
                                'qty' => $take,
                                'ed' => $b->tanggal_kadaluarsa ? \Carbon\Carbon::parse($b->tanggal_kadaluarsa)->format('d/m/Y') : null,
                            ];
                            $remaining -= $take;
                        }
                    @endphp
                    <div class="p-4 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-semibold text-slate-900 text-sm">{{ $detail->barang->nama_barang }}</div>
                                <div class="font-mono text-[11px] text-slate-500">{{ $detail->barang->kode_barang }}</div>
                            </div>
                            @if($detail->barang->stok >= $detail->jumlah)
                                <span class="text-[11px] font-medium text-slate-600">Tersedia (Sisa {{ $detail->barang->stok }})</span>
                            @else
                                <span class="text-[11px] font-semibold text-rose-600">Kurang {{ $detail->jumlah - $detail->barang->stok }}</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-slate-600">
                            <span>
                                {{ $detail->barang->lokasi_gudang ?? 'Cold Storage' }}
                                @if($detail->barang->kode_rak)
                                    &bull; Rak {{ $detail->barang->kode_rak }}
                                @endif
                            </span>
                            <span class="font-bold text-slate-900">{{ $detail->jumlah }} {{ $detail->barang->satuan }}</span>
                        </div>

                        <div class="text-[11px] text-slate-500">
                            @if(!empty($fefoPicks))
                                @foreach($fefoPicks as $pick)
                                    <span class="inline-block mr-2 font-mono text-slate-700">
                                        #{{ $pick['lot'] }} ({{ $pick['qty'] }} {{ $barang->satuan }}@if($pick['ed']), ED {{ $pick['ed'] }}@endif)
                                    </span>
                                @endforeach
                            @else
                                <span class="italic text-slate-400">Tidak ada batch aktif</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-5">Kode</th>
                            <th class="py-3 px-5">Nama Barang</th>
                            <th class="py-3 px-5">Lokasi</th>
                            <th class="py-3 px-5">Batch Terpilih</th>
                            <th class="py-3 px-5 text-right">Diminta</th>
                            <th class="py-3 px-5 text-right">Status Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($permintaan->details as $detail)
                            @php
                                $barang = $detail->barang;
                                $batches = $barang->batches ?? collect();
                                $remaining = $detail->jumlah;
                                $fefoPicks = [];
                                foreach ($batches as $b) {
                                    if ($remaining <= 0) break;
                                    $take = min((float)$b->stok, $remaining);
                                    $fefoPicks[] = [
                                        'lot' => $b->batch_number,
                                        'qty' => $take,
                                        'ed' => $b->tanggal_kadaluarsa ? \Carbon\Carbon::parse($b->tanggal_kadaluarsa)->format('d/m/Y') : null,
                                    ];
                                    $remaining -= $take;
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-5 font-mono text-slate-500 text-xs">{{ $detail->barang->kode_barang }}</td>
                                <td class="py-3.5 px-5 font-semibold text-slate-900">{{ $detail->barang->nama_barang }}</td>
                                <td class="py-3.5 px-5 text-xs text-slate-600">
                                    <span class="text-slate-800 font-medium">{{ $detail->barang->lokasi_gudang ?? 'Cold Storage' }}</span>
                                    @if($detail->barang->kode_rak)
                                        <span class="text-slate-400 block mt-0.5 font-mono">Rak {{ $detail->barang->kode_rak }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-xs">
                                    @if(!empty($fefoPicks))
                                        <div class="space-y-1">
                                            @foreach($fefoPicks as $pick)
                                                <div class="font-mono text-slate-700">
                                                    #{{ $pick['lot'] }}
                                                    <span class="text-slate-500">&middot; {{ $pick['qty'] }} {{ $barang->satuan }}</span>
                                                    @if($pick['ed'])
                                                        <span class="text-slate-400">&middot; ED {{ $pick['ed'] }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic">Tidak ada batch aktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 font-semibold text-slate-900 text-right font-mono">{{ $detail->jumlah }} {{ $detail->barang->satuan }}</td>
                                <td class="py-3.5 px-5 text-right text-xs">
                                    @if($detail->barang->stok >= $detail->jumlah)
                                        <span class="text-slate-600">Tersedia <span class="text-slate-400">(Sisa {{ $detail->barang->stok }})</span></span>
                                    @else
                                        <span class="font-semibold text-rose-600">Kurang {{ $detail->jumlah - $detail->barang->stok }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- QC DEFROST & SUSUT BERAT (FRM.JFD.01.10 Rev. 0) -->
        @if($permintaan->status === 'selesai')
            @php
                $totalBeratKeluar = (float) $permintaan->barangKeluars->sum('jumlah');
                $qc = $permintaan->qcInspection;
            @endphp

            @if($qc)
                <!-- Hasil QC Defrost Selesai -->
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-semibold text-slate-800">Pengecekan Bahan Baku Sesudah Defrost</h3>
                                <span class="text-[11px] font-mono text-slate-400">FRM.JFD.01.10 Rev. 0</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Diperiksa {{ \Carbon\Carbon::parse($qc->tanggal_cek)->format('d M Y') }} {{ $qc->jam_cek }} &bull; Oleh {{ $qc->user->name ?? '-' }}
                            </p>
                        </div>

                        @if($qc->status_qc === 'pass')
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                Lolos Defrost (Pass)
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                Ditolak / Retur (Fail)
                            </span>
                        @endif
                    </div>

                    <div class="p-5 space-y-5">
                        <!-- Ringkasan Timbangan & Suhu (Clean Grid tanpa nested cards berlebihan) -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <span class="text-xs text-slate-500 block">Berat Keluar Gudang</span>
                                <span class="text-lg font-bold text-slate-900 font-mono mt-1 block">{{ number_format($qc->berat_keluar_gudang, 2) }} Kg</span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-500 block">Berat Riil Diterima</span>
                                <span class="text-lg font-bold text-slate-900 font-mono mt-1 block">{{ number_format($qc->berat_riil_diterima, 2) }} Kg</span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-500 block">Susut (Drip Loss)</span>
                                <span class="text-lg font-bold {{ ($qc->susut_persen > 3) ? 'text-amber-600' : 'text-slate-900' }} font-mono mt-1 block">
                                    {{ number_format($qc->susut_kg, 2) }} Kg <span class="text-xs font-medium text-slate-500">({{ number_format($qc->susut_persen, 1) }}%)</span>
                                </span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-500 block">Suhu Sesudah Defrost</span>
                                <span class="text-lg font-bold text-slate-900 font-mono mt-1 block">{{ $qc->suhu !== null ? $qc->suhu . ' °C' : '-' }}</span>
                            </div>
                        </div>

                        <!-- Pemeriksaan Fisik (Ringkas satu baris bersih) -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="flex items-center justify-between sm:justify-start sm:gap-2">
                                <span class="text-slate-500">Bau / Aroma:</span>
                                <span class="{{ $qc->kondisi_aroma ? 'font-semibold text-slate-800' : 'font-semibold text-rose-600' }}">
                                    {{ $qc->kondisi_aroma ? 'Normal' : 'Tidak Normal' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between sm:justify-start sm:gap-2">
                                <span class="text-slate-500">Tekstur:</span>
                                <span class="{{ $qc->kondisi_tekstur ? 'font-semibold text-slate-800' : 'font-semibold text-rose-600' }}">
                                    {{ $qc->kondisi_tekstur ? 'Normal' : 'Tidak Normal' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between sm:justify-start sm:gap-2">
                                <span class="text-slate-500">Penampakan:</span>
                                <span class="{{ $qc->kondisi_penampakan ? 'font-semibold text-slate-800' : 'font-semibold text-rose-600' }}">
                                    {{ $qc->kondisi_penampakan ? 'Normal' : 'Tidak Normal' }}
                                </span>
                            </div>
                        </div>

                        @if($qc->catatan || $qc->tindakan_koreksi)
                            <div class="pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                                @if($qc->catatan)
                                    <div><span class="font-semibold text-slate-700">Catatan:</span> {{ $qc->catatan }}</div>
                                @endif
                                @if($qc->tindakan_koreksi)
                                    <div><span class="font-semibold text-slate-700">Tindakan Koreksi:</span> {{ $qc->tindakan_koreksi }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Form Verifikasi QC Defrost & Timbangan Terima -->
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden" x-data="{
                    beratKeluar: {{ $totalBeratKeluar }},
                    beratRiil: {{ $totalBeratKeluar }},
                    get susutKg() {
                        const s = (this.beratKeluar - (parseFloat(this.beratRiil) || 0));
                        return s > 0 ? s.toFixed(2) : '0.00';
                    },
                    get susutPersen() {
                        if (this.beratKeluar <= 0) return '0.0';
                        const p = ((this.beratKeluar - (parseFloat(this.beratRiil) || 0)) / this.beratKeluar) * 100;
                        return p > 0 ? p.toFixed(2) : '0.0';
                    }
                }">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-semibold text-slate-800">Verifikasi QC Defrost &amp; Serah Terima Produksi</h3>
                            <span class="text-[11px] font-mono text-slate-400">FRM.JFD.01.10 Rev. 0</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                            Menunggu Verifikasi Produksi
                        </span>
                    </div>

                    <form method="POST" action="{{ route('permintaan-barang.verify-qc', $permintaan->id) }}" class="p-5 space-y-5">
                        @csrf

                        <!-- Timbangan & Kalkulasi Susut Otomatis -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1.5">
                                    Berat Keluar Gudang (Kg)
                                </label>
                                <div class="h-10 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm font-bold text-slate-800 flex items-center justify-between font-mono">
                                    <span>{{ number_format($totalBeratKeluar, 2) }}</span>
                                    <span class="text-xs text-slate-400 font-normal">Kg</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1.5">
                                    Berat Riil Terima Produksi (Kg) <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="berat_riil_diterima" x-model="beratRiil" required min="0.01" class="h-10 w-full rounded-lg border-slate-200 focus:border-slate-400 focus:ring-slate-200 text-sm font-bold text-slate-900 pr-10 font-mono">
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-xs text-slate-400">Kg</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1.5">
                                    Susut Berat (Drip Loss)
                                </label>
                                <div class="h-10 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm font-bold text-slate-800 flex items-center justify-between font-mono">
                                    <span x-text="susutKg + ' Kg'">0.00 Kg</span>
                                    <span class="text-xs text-slate-500 font-normal" x-text="'(' + susutPersen + '%)'">(0%)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Organoleptik & Suhu -->
                        <div class="pt-4 border-t border-slate-100">
                            <h5 class="text-xs font-semibold text-slate-700 mb-3">Pemeriksaan Fisik &amp; Suhu Defrost</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 bg-slate-50/40 hover:bg-slate-50 cursor-pointer transition-colors">
                                    <input type="checkbox" name="kondisi_aroma" value="1" checked class="rounded border-slate-300 text-slate-800 focus:ring-slate-400">
                                    <div class="text-xs">
                                        <span class="font-semibold text-slate-800 block">Bau / Aroma</span>
                                        <span class="text-slate-500 text-[11px]">Normal khas bahan</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 bg-slate-50/40 hover:bg-slate-50 cursor-pointer transition-colors">
                                    <input type="checkbox" name="kondisi_tekstur" value="1" checked class="rounded border-slate-300 text-slate-800 focus:ring-slate-400">
                                    <div class="text-xs">
                                        <span class="font-semibold text-slate-800 block">Tekstur</span>
                                        <span class="text-slate-500 text-[11px]">Kenyal tidak lembek</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 bg-slate-50/40 hover:bg-slate-50 cursor-pointer transition-colors">
                                    <input type="checkbox" name="kondisi_penampakan" value="1" checked class="rounded border-slate-300 text-slate-800 focus:ring-slate-400">
                                    <div class="text-xs">
                                        <span class="font-semibold text-slate-800 block">Penampakan</span>
                                        <span class="text-slate-500 text-[11px]">Warna segar normal</span>
                                    </div>
                                </label>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1.5">
                                        Suhu Defrost (°C) <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number" step="0.1" name="suhu" value="-12.0" required class="h-10 w-full rounded-lg border-slate-200 focus:border-slate-400 focus:ring-slate-200 text-xs font-bold pr-8 font-mono">
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-xs text-slate-400">°C</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Keputusan & Catatan -->
                        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1.5">
                                    Keputusan Hasil QC <span class="text-rose-500">*</span>
                                </label>
                                <select name="status_qc" class="h-10 w-full rounded-lg border-slate-200 focus:border-slate-400 focus:ring-slate-200 text-xs font-semibold text-slate-800">
                                    <option value="pass">Lolos / Siap Proses (Pass)</option>
                                    <option value="fail">Ditolak / Retur (Fail)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1.5">
                                    Catatan / Keterangan
                                </label>
                                <input type="text" name="catatan" placeholder="Contoh: Defrost sempurna, siap masuk proses olah" class="h-10 w-full rounded-lg border-slate-200 focus:border-slate-400 focus:ring-slate-200 text-xs">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition-colors">
                                Simpan Verifikasi QC Defrost
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        @endif

        <!-- Log Mutasi Keluar Terkait -->
        @if($permintaan->barangKeluars->isNotEmpty())
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100">
                    <h3 class="text-sm font-semibold text-slate-800">Log Mutasi Keluar</h3>
                </div>

                <!-- Mobile View -->
                <div class="md:hidden divide-y divide-slate-100">
                    @foreach($permintaan->barangKeluars as $keluar)
                        <div class="p-4 space-y-1 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-semibold text-slate-900">{{ $keluar->snapshot_nama_barang ?? ($keluar->barang->nama_barang ?? '-') }}</span>
                                <span class="font-mono font-semibold text-slate-800 shrink-0">-{{ $keluar->jumlah }} {{ $keluar->barang->satuan ?? '' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span>Oleh {{ $keluar->user->name ?? '-' }}</span>
                                <span>{{ \Carbon\Carbon::parse($keluar->tanggal)->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">Barang</th>
                                <th class="py-3 px-5 text-right">Jumlah Keluar</th>
                                <th class="py-3 px-5">Diserahkan Oleh</th>
                                <th class="py-3 px-5 text-right">Tanggal Penyerahan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($permintaan->barangKeluars as $keluar)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3.5 px-5 font-medium text-slate-900">{{ $keluar->snapshot_nama_barang ?? ($keluar->barang->nama_barang ?? '-') }}</td>
                                    <td class="py-3.5 px-5 font-mono font-semibold text-slate-800 text-right">-{{ $keluar->jumlah }} {{ $keluar->barang->satuan ?? '' }}</td>
                                    <td class="py-3.5 px-5 text-slate-600 text-xs">{{ $keluar->user->name ?? '-' }}</td>
                                    <td class="py-3.5 px-5 text-slate-500 text-xs text-right">{{ \Carbon\Carbon::parse($keluar->tanggal)->format('d F Y, H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
