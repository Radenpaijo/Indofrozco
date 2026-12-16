<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <x-back-button :href="route('purchase-orders.index')" />
                <div class="min-w-0">
                    <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight truncate">
                        {{ $po->no_po }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Detail Purchase Order</p>
                </div>
            </div>

            <a href="{{ route('purchase-orders.print', $po) }}" target="_blank"
                class="h-9 inline-flex items-center justify-center px-3.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition shrink-0 w-full sm:w-auto">
                <svg class="h-4 w-4 mr-1.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Dokumen PO
            </a>
        </div>
    </x-slot>

    <div class="w-full space-y-5">

        <!-- PO Info Card -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 flex-1">
                    <div>
                        <span class="text-xs text-slate-500 block">Nomor PO</span>
                        <span class="text-sm font-bold text-slate-900 font-mono mt-0.5 block">{{ $po->no_po }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Tanggal PO</span>
                        <span class="text-sm font-semibold text-slate-800 mt-0.5 block">{{ \Carbon\Carbon::parse($po->tanggal)->format('d M Y') }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Supplier (Vendor)</span>
                        <span class="text-sm font-semibold text-slate-800 mt-0.5 block truncate">{{ $po->supplier->nama_supplier ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Purchasing Staff</span>
                        <span class="text-sm font-semibold text-slate-800 mt-0.5 block truncate">{{ $po->user->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Payment Terms</span>
                        <span class="text-sm font-semibold text-slate-800 mt-0.5 block">{{ $po->syarat_pembayaran ?? 'Net 30 Days' }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-3 border-t border-slate-100 lg:pt-0 lg:border-t-0 lg:pl-4 lg:border-l lg:border-slate-200 shrink-0">
                    <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-semibold rounded-full {{ $po->status === 'dibatalkan' ? 'bg-rose-50 text-rose-700' : ($po->status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700') }}">
                        Status: {{ ucwords(str_replace('_', ' ', $po->status)) }}
                    </span>

                    @if(in_array($po->status, ['dikirim', 'diterima_sebagian']) && auth()->user()->hasRole(['admin', 'gudang']))
                        <a href="{{ route('barang-masuk.create', ['po_id' => $po->id]) }}" class="h-9 inline-flex items-center px-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition-colors">
                            Catat Penerimaan Barang
                        </a>
                    @endif

                    @if(in_array($po->status, ['dikirim', 'diterima_sebagian']) && auth()->user()->hasRole(['admin', 'purchasing']))
                        <div x-data="{ open: false }">
                            <button type="button" @click="open = true" class="h-9 inline-flex items-center px-3.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-xl transition-colors">
                                Batalkan PO
                            </button>
                            <div x-show="open" x-cloak x-transition.opacity
                                class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-xs p-0 sm:p-4 text-left"
                                @keydown.escape.window="open = false">
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="translate-y-full sm:translate-y-0 sm:opacity-0 sm:scale-95"
                                    x-transition:enter-end="translate-y-0 sm:opacity-100 sm:scale-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="translate-y-0 sm:opacity-100 sm:scale-100"
                                    x-transition:leave-end="translate-y-full sm:translate-y-0 sm:opacity-0 sm:scale-95"
                                    @click.outside="open = false"
                                    class="w-full max-w-md rounded-t-3xl sm:rounded-2xl bg-white shadow-2xl overflow-hidden border-t sm:border border-slate-100 max-h-[92vh] flex flex-col">
                                    <div class="w-10 h-1 bg-slate-300 rounded-full mx-auto my-2.5 sm:hidden shrink-0"></div>
                                    <div class="flex items-center justify-between border-b border-slate-100 px-5 sm:px-6 py-3.5 sm:py-4 shrink-0">
                                        <h3 class="text-base font-bold text-slate-900">Konfirmasi Pembatalan PO</h3>
                                        <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="px-5 sm:px-6 py-4 sm:py-5 space-y-3 overflow-y-auto">
                                        <p class="text-sm text-slate-700">Apakah Anda yakin ingin membatalkan PO <span class="font-mono font-bold text-slate-900">{{ $po->no_po }}</span>?</p>
                                    </div>
                                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 border-t border-slate-100 bg-slate-50/70 p-4 sm:px-6 sm:py-3.5 shrink-0">
                                        <button type="button" @click="open = false" class="w-full sm:w-auto h-11 sm:h-9 px-4 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-100 active:bg-slate-200 border border-slate-300 rounded-xl transition-colors flex items-center justify-center">Batal</button>
                                        <form method="POST" action="{{ route('purchase-orders.cancel', $po->id) }}" class="w-full sm:w-auto">
                                            @csrf
                                            <button type="submit" class="w-full sm:w-auto h-12 sm:h-9 px-5 text-sm sm:text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-xl shadow-sm transition-colors flex items-center justify-center">Ya, Batalkan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Item Details -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">Daftar Detail Barang PO &amp; Pemenuhan</h3>
                <span class="text-xs text-slate-400">{{ $po->details->count() }} item</span>
            </div>

            @php $calculatedSubtotal = 0; @endphp

            <!-- Mobile Cards View -->
            <div class="p-4 space-y-3 sm:hidden">
                @foreach($po->details as $detail)
                    @php
                        $receivedQty = $po->barangMasuks->where('barang_id', $detail->barang_id)->sum('jumlah');
                        $itemSubtotal = $detail->subtotal > 0 ? $detail->subtotal : ($detail->jumlah * $detail->harga_satuan);
                        $calculatedSubtotal += $itemSubtotal;
                    @endphp
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="font-semibold text-sm text-slate-900 block leading-tight">{{ $detail->snapshot_nama_barang ?? ($detail->barang->nama_barang ?? '-') }}</span>
                                <span class="font-mono text-xs text-slate-500 mt-0.5 block">{{ $detail->barang->kode_barang ?? '-' }}</span>
                            </div>
                            <div class="shrink-0 text-right">
                                @if($receivedQty >= $detail->jumlah)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                                @elseif($receivedQty > 0)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Kurang {{ $detail->jumlah - $receivedQty }}</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">Belum Datang</span>
                                @endif
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/70">
                            <div>
                                <span class="text-[11px] text-slate-500 block">Dipesan</span>
                                <span class="font-semibold text-slate-800 font-mono">{{ $detail->jumlah }} {{ $detail->barang->satuan ?? '' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-500 block">Diterima Aktual</span>
                                <span class="font-semibold text-slate-800 font-mono">{{ $receivedQty }} {{ $detail->barang->satuan ?? '' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-500 block">Harga Satuan</span>
                                <span class="text-slate-700 font-mono">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-500 block">Subtotal</span>
                                <span class="font-semibold text-slate-900 font-mono">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Table View -->
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-5">Kode Barang</th>
                            <th class="py-3 px-5">Nama Barang (PO)</th>
                            <th class="py-3 px-5 text-right">Jumlah Pesan</th>
                            <th class="py-3 px-5 text-right">Harga Satuan</th>
                            <th class="py-3 px-5 text-right">Subtotal</th>
                            <th class="py-3 px-5 text-right">Diterima</th>
                            <th class="py-3 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @php $calculatedSubtotal = 0; @endphp
                        @foreach($po->details as $detail)
                            @php
                                $receivedQty = $po->barangMasuks->where('barang_id', $detail->barang_id)->sum('jumlah');
                                $itemSubtotal = $detail->subtotal > 0 ? $detail->subtotal : ($detail->jumlah * $detail->harga_satuan);
                                $calculatedSubtotal += $itemSubtotal;
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-600">{{ $detail->barang->kode_barang ?? '-' }}</td>
                                <td class="py-3.5 px-5 font-semibold text-slate-900">{{ $detail->snapshot_nama_barang ?? ($detail->barang->nama_barang ?? '-') }}</td>
                                <td class="py-3.5 px-5 text-slate-800 font-semibold font-mono text-right">{{ $detail->jumlah }} {{ $detail->barang->satuan ?? '' }}</td>
                                <td class="py-3.5 px-5 text-slate-700 font-mono text-right">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 text-slate-900 font-semibold font-mono text-right">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 font-semibold text-slate-800 font-mono text-right">{{ $receivedQty }}</td>
                                <td class="py-3.5 px-5 text-right">
                                    @if($receivedQty >= $detail->jumlah)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                                    @elseif($receivedQty > 0)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Kurang {{ $detail->jumlah - $receivedQty }}</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Belum Datang</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Financial Summary -->
            <div class="p-5 bg-slate-50/60 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <span class="text-xs font-semibold text-slate-500 block mb-1.5">Catatan Instruksi PO</span>
                    <p class="text-sm text-slate-700 bg-white p-3.5 rounded-xl border border-slate-200">{{ $po->catatan ?? 'Tidak ada catatan instruksi khusus.' }}</p>
                </div>

                <div class="space-y-2 bg-white p-4 rounded-xl border border-slate-200 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Subtotal Item</span>
                        <span class="font-semibold text-slate-800 font-mono">Rp {{ number_format($po->subtotal > 0 ? $po->subtotal : $calculatedSubtotal, 0, ',', '.') }}</span>
                    </div>

                    @if($po->diskon > 0)
                        <div class="flex justify-between items-center text-rose-600">
                            <span>Potongan Diskon</span>
                            <span class="font-semibold font-mono">- Rp {{ number_format($po->diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Pajak PPN ({{ number_format($po->pajak_persen ?? 11, 1) }}%)</span>
                        <span class="font-semibold text-slate-800 font-mono">Rp {{ number_format($po->pajak_nominal, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-base font-bold text-slate-900 border-t border-slate-200 pt-2.5">
                        <span>Total Keseluruhan</span>
                        <span class="font-mono">Rp {{ number_format($po->total_harga > 0 ? $po->total_harga : $calculatedSubtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Goods Receipt History (Responsive Cards + Desktop Table) -->
        @if($po->barangMasuks->isNotEmpty())
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100">
                    <h3 class="text-sm font-semibold text-slate-800">Riwayat Penerimaan Gudang</h3>
                </div>

                <!-- Mobile View -->
                <div class="sm:hidden divide-y divide-slate-100">
                    @foreach($po->barangMasuks as $masuk)
                        <div class="p-4 space-y-1.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-semibold text-sm text-slate-900 block">{{ $masuk->snapshot_nama_barang ?? ($masuk->barang->nama_barang ?? '-') }}</span>
                                    <span class="font-mono text-slate-500">{{ $masuk->no_masuk }} &bull; SJ: {{ $masuk->no_surat_jalan }}</span>
                                </div>
                                <span class="font-mono font-semibold text-slate-900 shrink-0">+{{ $masuk->jumlah }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span>Oleh {{ $masuk->user->name ?? '-' }}</span>
                                <span>{{ \Carbon\Carbon::parse($masuk->tanggal)->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">No. Penerimaan</th>
                                <th class="py-3 px-5">Surat Jalan</th>
                                <th class="py-3 px-5">Nama Barang</th>
                                <th class="py-3 px-5 text-right">Jumlah Diterima</th>
                                <th class="py-3 px-5">Penerima</th>
                                <th class="py-3 px-5 text-right">Tanggal Masuk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($po->barangMasuks as $masuk)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-700">{{ $masuk->no_masuk }}</td>
                                    <td class="py-3.5 px-5 text-slate-700">{{ $masuk->no_surat_jalan }}</td>
                                    <td class="py-3.5 px-5 text-slate-900 font-medium">{{ $masuk->snapshot_nama_barang ?? ($masuk->barang->nama_barang ?? '-') }}</td>
                                    <td class="py-3.5 px-5 font-mono font-semibold text-slate-900 text-right">+{{ $masuk->jumlah }}</td>
                                    <td class="py-3.5 px-5 text-slate-600 text-xs">{{ $masuk->user->name ?? '-' }}</td>
                                    <td class="py-3.5 px-5 text-slate-500 text-xs text-right">{{ \Carbon\Carbon::parse($masuk->tanggal)->format('d M Y, H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
