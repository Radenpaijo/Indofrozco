<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengeluaran Barang - {{ $permintaan->no_permintaan }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-cropped.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --ink: #18212f;
            --muted: #697386;
            --line: #d7dde5;
            --soft: #f5f7f9;
            --green: #26734d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eef1f4;
            color: var(--ink);
            font-family: "IBM Plex Sans", "Segoe UI", sans-serif;
            font-size: 12px;
            line-height: 1.42;
        }

        .toolbar {
            width: 210mm;
            margin: 12mm auto 5mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .toolbar-title {
            font-size: 13px;
            font-weight: 700;
        }

        .toolbar-actions {
            display: flex;
            gap: 8px;
        }

        .toolbar button {
            border: 1px solid #bbc3cf;
            border-radius: 6px;
            background: #fff;
            color: var(--ink);
            padding: 8px 12px;
            font: 600 12px Arial, Helvetica, sans-serif;
            cursor: pointer;
        }

        .toolbar button.primary {
            border-color: var(--ink);
            background: var(--ink);
            color: #fff;
        }

        .document {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 12mm;
            padding: 12mm 14mm 10mm;
            background: #fff;
            border: 1px solid #cfd5dd;
        }

        .document-header {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: start;
            padding-bottom: 7mm;
            border-bottom: 2px solid var(--ink);
        }

        .company {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .company-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .company-name {
            margin: 0 0 3px;
            font-size: 17px;
            line-height: 1.1;
            letter-spacing: 0;
        }

        .company-address,
        .company-label {
            margin: 0;
            color: var(--muted);
            font-size: 9.5px;
        }

        .document-title {
            text-align: right;
        }

        .document-title h2 {
            margin: 2px 0 5px;
            font-size: 16px;
            line-height: 1.15;
        }

        .document-number {
            font-family: "IBM Plex Mono", "Courier New", monospace;
            font-size: 12px;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            margin-top: 6px;
            border: 1px solid #9bb9a7;
            border-radius: 4px;
            padding: 3px 7px;
            color: var(--green);
            background: #edf6f1;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status.pending {
            border-color: #cdbb7b;
            color: #775f17;
            background: #fbf7e8;
        }

        .status.rejected {
            border-color: #d2a1a1;
            color: #8a3333;
            background: #faf0f0;
        }

        .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12mm;
            margin: 7mm 0;
        }

        .meta-row {
            display: grid;
            grid-template-columns: 34mm 1fr;
            min-height: 19px;
            border-bottom: 1px dotted #dfe3e8;
        }

        .meta-label {
            color: var(--muted);
        }

        .meta-value {
            font-weight: 700;
        }

        .section-title {
            margin: 0 0 3mm;
            font-size: 11.5px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .item-table {
            margin-bottom: 7mm;
            font-size: 10.5px;
        }

        .item-table th,
        .item-table td {
            border: 1px solid var(--line);
            padding: 7px 6px;
            vertical-align: top;
        }

        .item-table th {
            background: var(--soft);
            font-size: 9.5px;
            font-weight: 700;
            text-align: left;
        }

        .item-table th.center,
        .item-table td.center {
            text-align: center;
        }

        .item-table th.right,
        .item-table td.right {
            text-align: right;
        }

        .item-name,
        .batch-number {
            font-weight: 700;
        }

        .item-code,
        .subtext {
            color: var(--muted);
            font-size: 9.5px;
        }

        .item-code,
        .batch-number,
        .quantity,
        .date {
            font-family: "IBM Plex Mono", "Courier New", monospace;
        }

        .stock-ok {
            color: var(--green);
            font-weight: 700;
        }

        .stock-short {
            color: #9a3434;
            font-weight: 700;
        }

        .approval {
            border: 1px solid var(--line);
            border-top: 3px solid var(--ink);
            padding: 5mm;
        }

        .approval-title {
            margin: 0 0 4mm;
            font-size: 11.5px;
            text-transform: uppercase;
        }

        .approval-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8mm;
        }

        .approval-item {
            min-height: 22mm;
            border-right: 1px solid var(--line);
        }

        .approval-item:last-child {
            border-right: 0;
        }

        .approval-label {
            display: block;
            margin-bottom: 2mm;
            color: var(--muted);
            font-size: 9.5px;
            text-transform: uppercase;
        }

        .approval-name {
            display: block;
            font-weight: 700;
        }

        .approval-meta {
            color: var(--muted);
            font-size: 9.5px;
        }

        .signature-note {
            margin-top: 7mm;
            color: var(--muted);
            font-size: 9.5px;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            body {
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .document {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                border: 0;
                padding: 12mm 14mm 10mm;
            }
        }

    </style>
</head>
<body>
    @php
        $verificationTime = $permintaan->status === 'selesai'
            ? \Carbon\Carbon::parse($permintaan->barangKeluars->first()?->tanggal ?? $permintaan->updated_at)
            : null;
        $verifier = $permintaan->barangKeluars->first()?->user;
    @endphp

    <div class="toolbar no-print">
        <div class="toolbar-title">Bukti Pengeluaran Barang Gudang</div>
        <div class="toolbar-actions">
            <button type="button" class="primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <button type="button" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <main class="document">
        <header class="document-header">
            <div class="company">
                <img src="{{ asset('images/logo-cropped.png') }}" alt="INDOFROZ" class="company-logo">
                <div>
                    <h1 class="company-name">PT. INDOFROZ PANGAN NUSA</h1>
                    <p class="company-label">Warehouse Management System - Divisi Cold Storage</p>
                    <p class="company-address">Jalan Raya Gragal Rt.5 Rw.2, Dusun Kedungaron, Desa Gajahbendo, Beji, Pasuruan, Jawa Timur 67154</p>
                </div>
            </div>
            <div class="document-title">
                <h2>BUKTI PENGELUARAN BARANG DIGITAL</h2>
                <div class="document-number">{{ $permintaan->no_permintaan }}</div>
                @if($permintaan->status === 'selesai')
                    <span class="status">Terverifikasi - Selesai</span>
                @elseif($permintaan->status === 'pending')
                    <span class="status pending">Menunggu verifikasi gudang</span>
                @else
                    <span class="status rejected">Ditolak</span>
                @endif
            </div>
        </header>

        <section class="meta">
            <div>
                <div class="meta-row">
                    <span class="meta-label">Nomor permintaan</span>
                    <span class="meta-value">{{ $permintaan->no_permintaan }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Waktu pengajuan</span>
                    <span class="meta-value">{{ \Carbon\Carbon::parse($permintaan->tanggal)->format('d/m/Y H:i') }} WIB</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Pemohon</span>
                    <span class="meta-value">{{ $permintaan->user->name ?? '-' }} (Produksi)</span>
                </div>
            </div>
            <div>
                <div class="meta-row">
                    <span class="meta-label">Waktu verifikasi</span>
                    <span class="meta-value">{{ $verificationTime ? $verificationTime->format('d/m/Y H:i') . ' WIB' : '-' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Petugas gudang</span>
                    <span class="meta-value">{{ $verifier->name ?? '-' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Metode alokasi</span>
                    <span class="meta-value">FEFO / Batch terpilih</span>
                </div>
            </div>
        </section>

        <section>
            <h3 class="section-title">Rincian barang</h3>
            <table class="item-table">
                <thead>
                    <tr>
                        <th class="center" style="width: 28px;">No</th>
                        <th>Barang</th>
                        <th>Gudang / Lokasi</th>
                        <th>Batch</th>
                        <th class="center" style="width: 76px;">Expired</th>
                        <th class="right" style="width: 70px;">Jumlah</th>
                        <th class="center" style="width: 64px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permintaan->details as $idx => $detail)
                        @php
                            $barang = $detail->barang;
                            $gudangName = $barang->location?->warehouse?->name ?? $barang->lokasi_gudang ?? 'Gudang Utama';
                            $lokasiName = $barang->location?->name ?? $barang->location?->code ?? $barang->kode_rak ?? '-';
                            $remaining = (float) $detail->jumlah;
                            $allocated = [];

                            foreach ($barang->batches as $batch) {
                                if ($remaining <= 0) {
                                    break;
                                }

                                $take = min((float) $batch->stok, $remaining);
                                if ($take <= 0) {
                                    continue;
                                }

                                $allocated[] = [
                                    'number' => $batch->batch_number,
                                    'qty' => $take,
                                    'expired' => $batch->tanggal_kadaluarsa
                                        ? \Carbon\Carbon::parse($batch->tanggal_kadaluarsa)->format('d/m/Y')
                                        : '-',
                                ];
                                $remaining -= $take;
                            }
                        @endphp
                        <tr>
                            <td class="center" data-label="No">{{ $idx + 1 }}</td>
                            <td data-label="Barang">
                                <div class="item-name">{{ $barang->nama_barang }}</div>
                                <div class="item-code">{{ $barang->kode_barang }}</div>
                            </td>
                            <td data-label="Gudang / Lokasi">
                                <div>{{ $gudangName }}</div>
                                <div class="subtext">Rak {{ $lokasiName }}</div>
                            </td>
                            <td data-label="Batch">
                                @forelse($allocated as $itemBatch)
                                    <div class="batch-number">{{ $itemBatch['number'] }}</div>
                                    <div class="subtext">{{ number_format($itemBatch['qty'], 2, ',', '.') }} {{ $barang->satuan }}</div>
                                @empty
                                    <span class="stock-short">Belum ada batch</span>
                                @endforelse
                            </td>
                            <td class="center date" data-label="Expired">
                                @forelse($allocated as $itemBatch)
                                    <div>{{ $itemBatch['expired'] }}</div>
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td class="right quantity" data-label="Jumlah">{{ number_format($detail->jumlah, 2, ',', '.') }} {{ $barang->satuan }}</td>
                            <td class="center" data-label="Status">
                                @if((float) $barang->stok >= (float) $detail->jumlah)
                                    <span class="stock-ok">Tersedia</span>
                                @else
                                    <span class="stock-short">Kurang {{ number_format((float) $detail->jumlah - (float) $barang->stok, 2, ',', '.') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="approval">
            <h3 class="approval-title">Pengesahan dokumen</h3>
            <div class="approval-grid">
                <div class="approval-item">
                    <span class="approval-label">Diajukan oleh</span>
                    <span class="approval-name">{{ $permintaan->user->name ?? '-' }}</span>
                    <span class="approval-meta">Produksi - {{ \Carbon\Carbon::parse($permintaan->tanggal)->format('d/m/Y H:i') }}</span>
                </div>
                <div class="approval-item">
                    <span class="approval-label">Diserahkan oleh</span>
                    <span class="approval-name">{{ $verifier->name ?? '-' }}</span>
                    <span class="approval-meta">{{ $verificationTime ? $verificationTime->format('d/m/Y H:i') : 'Menunggu verifikasi' }}</span>
                </div>
                <div class="approval-item">
                    <span class="approval-label">Referensi transaksi</span>
                    <span class="approval-name">{{ $permintaan->no_permintaan }}</span>
                    <span class="approval-meta">WMS INDOFROZ</span>
                </div>
            </div>
        </section>

        <div class="signature-note">
            Dokumen ini dibuat dari data transaksi gudang dan dapat dicetak sebagai bukti pengeluaran barang.
        </div>
    </main>
</body>
</html>
