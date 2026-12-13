<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - PT. INDOFROZ PANGAN NUSA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cropped.png') }}">
    @include('components.print-document-styles')
</head>
<body>
    <div class="print-toolbar no-print">
        <div class="print-toolbar-title">
            @if($reportType === 'gudang')
                Preview Laporan Gudang
            @elseif($reportType === 'pembelian')
                Preview Laporan Pembelian
            @else
                Preview Laporan Produksi
            @endif
        </div>
        <div class="print-toolbar-actions">
            <button type="button" class="primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <button type="button" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <main class="print-document">
        <header class="print-header">
            <div class="print-company">
                <img src="{{ asset('images/logo-cropped.png') }}" alt="INDOFROZ" class="print-company-logo">
                <div>
                    <h1 class="print-company-name">PT. INDOFROZ PANGAN NUSA</h1>
                    <p class="print-company-label">Warehouse Management System - Divisi Cold Storage</p>
                    <p class="print-company-address">Jalan Raya Gragal Rt.5 Rw.2, Dusun Kedungaron, Desa Gajahbendo, Beji, Pasuruan, Jawa Timur 67154</p>
                </div>
            </div>
            <div class="print-document-title">
                <h2>
                    @if($reportType === 'gudang')
                        LAPORAN MUTASI BARANG
                    @elseif($reportType === 'pembelian')
                        LAPORAN PURCHASE ORDER
                    @else
                        LAPORAN PRODUKSI
                    @endif
                </h2>
                <div class="print-document-number">
                    {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                </div>
            </div>
        </header>

        <section class="print-meta">
            <div class="print-meta-box">
                <h3 class="print-meta-title">Periode Laporan</h3>
                <div class="print-meta-line">
                    <span class="print-meta-label">Tanggal mulai</span>
                    <span class="print-meta-value">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</span>
                </div>
                <div class="print-meta-line">
                    <span class="print-meta-label">Tanggal selesai</span>
                    <span class="print-meta-value">{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="print-meta-box">
                <h3 class="print-meta-title">Informasi Cetak</h3>
                <div class="print-meta-line">
                    <span class="print-meta-label">Dicetak oleh</span>
                    <span class="print-meta-value">{{ auth()->user()->name }}</span>
                </div>
                <div class="print-meta-line">
                    <span class="print-meta-label">Tanggal cetak</span>
                    <span class="print-meta-value">{{ now()->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>
        </section>

        @if($reportType === 'gudang')
            <h3 class="print-section-title">Mutasi Barang Gudang</h3>
            <table class="print-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mutasi</th>
                        <th>No. Transaksi</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th class="right">Jumlah</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @php $merged = collect(); @endphp
                    @foreach($reportData['masuk'] as $m)
                        @php $m->jenis = 'MASUK'; $merged->push($m); @endphp
                    @endforeach
                    @foreach($reportData['keluar'] as $k)
                        @php $k->jenis = 'KELUAR'; $merged->push($k); @endphp
                    @endforeach
                    @php $merged = $merged->sortBy('tanggal'); @endphp
                    @forelse($merged as $log)
                        <tr>
                            <td class="print-mono">{{ $log->tanggal->format('d/m/Y H:i') }}</td>
                            <td class="print-strong">{{ $log->jenis }}</td>
                            <td class="print-mono">{{ $log->jenis === 'MASUK' ? $log->no_masuk : ($log->permintaanBarang ? $log->permintaanBarang->no_permintaan : 'RILIS MANUAL') }}</td>
                            <td class="print-mono">{{ $log->barang->kode_barang ?? '-' }}</td>
                            <td>{{ $log->snapshot_nama_barang ?? ($log->barang->nama_barang ?? '-') }}</td>
                            <td class="right print-mono print-strong">{{ $log->jenis === 'MASUK' ? '+' : '-' }}{{ $log->jumlah }}</td>
                            <td>{{ $log->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="center print-muted">Tidak ada transaksi dalam rentang tanggal terpilih.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($reportType === 'pembelian')
            <h3 class="print-section-title">Purchase Order</h3>
            <table class="print-table">
                <thead>
                    <tr>
                        <th>No. PO</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Barang</th>
                        <th class="right">Jumlah</th>
                        <th class="right">Harga Satuan</th>
                        <th class="right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sumTotalPO = 0; @endphp
                    @forelse($reportData['pos'] as $po)
                        @foreach($po->details as $d)
                            @php
                                $itemTotal = $d->jumlah * $d->harga_satuan;
                                $sumTotalPO += $itemTotal;
                            @endphp
                            <tr>
                                <td class="print-mono">{{ $po->no_po }}</td>
                                <td>{{ \Carbon\Carbon::parse($po->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $po->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $d->snapshot_nama_barang ?? ($d->barang->nama_barang ?? '-') }}</td>
                                <td class="right print-mono">{{ $d->jumlah }}</td>
                                <td class="right print-mono">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td class="right print-mono print-strong">Rp {{ number_format($itemTotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="7" class="center print-muted">Tidak ada purchase order dalam rentang tanggal terpilih.</td></tr>
                    @endforelse
                    @if($reportData['pos']->isNotEmpty())
                        <tr>
                            <td colspan="6" class="right print-strong">Akumulasi Total PO</td>
                            <td class="right print-mono print-strong">Rp {{ number_format($sumTotalPO, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        @else
            <h3 class="print-section-title">Permintaan Produksi</h3>
            <table class="print-table">
                <thead>
                    <tr>
                        <th>No. Permintaan</th>
                        <th>Tanggal</th>
                        <th>Pemohon</th>
                        <th>Nama Barang</th>
                        <th class="right">Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData['permintaans'] as $req)
                        @foreach($req->details as $d)
                            <tr>
                                <td class="print-mono">{{ $req->no_permintaan }}</td>
                                <td>{{ \Carbon\Carbon::parse($req->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $req->user->name ?? '-' }}</td>
                                <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                                <td class="right print-mono print-strong">{{ $d->jumlah }}</td>
                                <td>{{ strtoupper($req->status) }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="6" class="center print-muted">Tidak ada pengajuan produksi dalam rentang tanggal terpilih.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        <div class="print-signatures">
            <div class="print-signature">
                <strong>Dibuat oleh</strong>
                <span class="print-signature-name">{{ auth()->user()->name }}</span>
                <span class="print-muted">{{ now()->format('d/m/Y') }}</span>
            </div>
            <div class="print-signature">
                <strong>Diketahui oleh</strong>
                <span class="print-signature-name">(Nama &amp; Tanda Tangan)</span>
                <span class="print-muted">Tanggal: ................</span>
            </div>
            <div class="print-signature">
                <strong>Bagian Gudang</strong>
                <span class="print-signature-name">................................</span>
                <span class="print-muted">Tanggal: ................</span>
            </div>
        </div>

        <div class="print-footer-note">
            <span>WMS INDOFROZ</span>
            <span>Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB</span>
        </div>
    </main>
</body>
</html>
