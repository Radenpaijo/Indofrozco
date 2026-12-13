<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Stok - {{ $barang->nama_barang }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cropped.png') }}">
    @include('components.print-document-styles')
</head>
<body>
    <div class="print-toolbar no-print">
        <div class="print-toolbar-title">Preview Kartu Stok Barang</div>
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
                <h2>KARTU STOK BARANG</h2>
                <div class="print-document-number">{{ $barang->kode_barang }}</div>
            </div>
        </header>

        <section class="print-meta">
            <div class="print-meta-box">
                <h3 class="print-meta-title">Identitas Barang</h3>
                <div class="print-meta-line">
                    <span class="print-meta-label">Nama barang</span>
                    <span class="print-meta-value">{{ $barang->nama_barang }}</span>
                </div>
                <div class="print-meta-line">
                    <span class="print-meta-label">Kode barang</span>
                    <span class="print-meta-value print-mono">{{ $barang->kode_barang }}</span>
                </div>
            </div>
            <div class="print-meta-box">
                <h3 class="print-meta-title">Lokasi dan Periode</h3>
                <div class="print-meta-line">
                    <span class="print-meta-label">Lokasi / rak</span>
                    <span class="print-meta-value">{{ $barang->lokasi_gudang ?? 'Gudang Utama' }} / {{ $barang->kode_rak ?? '-' }}</span>
                </div>
                <div class="print-meta-line">
                    <span class="print-meta-label">Periode</span>
                    <span class="print-meta-value">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
                </div>
            </div>
        </section>

        <h3 class="print-section-title">Mutasi Stok</h3>
        <table class="print-table">
            <thead>
                <tr>
                    <th style="width: 84px;">Tanggal</th>
                    <th>Referensi / Lot</th>
                    <th class="right" style="width: 78px;">Masuk</th>
                    <th class="right" style="width: 78px;">Keluar</th>
                    <th class="right" style="width: 78px;">Sisa</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="print-mono">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</td>
                    <td class="print-strong">Saldo awal periode</td>
                    <td class="right">-</td>
                    <td class="right">-</td>
                    <td class="right print-mono print-strong">{{ number_format($initialBalance, 2, ',', '.') }}</td>
                </tr>

                @php $runningBalance = $initialBalance; @endphp
                @forelse($transactions as $transaction)
                    @php
                        $qtyIn = $transaction->type === 'IN' ? (float) $transaction->jumlah : 0;
                        $qtyOut = $transaction->type === 'OUT' ? (float) $transaction->jumlah : 0;
                        $runningBalance += $qtyIn - $qtyOut;

                        $lotInfo = '';
                        if (!empty($transaction->batch?->batch_number)) {
                            $lotInfo = 'Lot: ' . $transaction->batch->batch_number;
                        }
                        if (!empty($transaction->batch?->tanggal_kadaluarsa)) {
                            $lotInfo .= ($lotInfo ? ' | ' : '') . 'ED: ' . \Carbon\Carbon::parse($transaction->batch->tanggal_kadaluarsa)->format('d/m/Y');
                        }
                    @endphp
                    <tr>
                        <td class="print-mono">{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}</td>
                        <td>
                            <div class="print-strong">{{ $transaction->nomor_referensi ?: ($transaction->type === 'IN' ? 'Barang Masuk' : 'Pengeluaran') }}</div>
                            @if($lotInfo)
                                <div class="print-muted print-mono">{{ $lotInfo }}</div>
                            @endif
                        </td>
                        <td class="right print-mono">{{ $qtyIn > 0 ? number_format($qtyIn, 2, ',', '.') : '-' }}</td>
                        <td class="right print-mono">{{ $qtyOut > 0 ? number_format($qtyOut, 2, ',', '.') : '-' }}</td>
                        <td class="right print-mono print-strong">{{ number_format($runningBalance, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="center print-muted">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
                <tr>
                    <td colspan="4" class="right print-strong">Saldo Akhir</td>
                    <td class="right print-mono print-strong">{{ number_format($runningBalance, 2, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="print-signatures">
            <div class="print-signature">
                <strong>Dibuat oleh</strong>
                <span class="print-signature-name">{{ auth()->user()->name }}</span>
                <span class="print-muted">{{ now()->format('d/m/Y') }}</span>
            </div>
            <div class="print-signature">
                <strong>Diperiksa oleh</strong>
                <span class="print-signature-name">................................</span>
                <span class="print-muted">Tanggal: ................</span>
            </div>
            <div class="print-signature">
                <strong>Gudang</strong>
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
