<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order - {{ $po->no_po }}</title>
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
        }

        * { box-sizing: border-box; }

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
            min-height: 38px;
            border: 1px solid #bbc3cf;
            border-radius: 6px;
            background: #fff;
            color: var(--ink);
            padding: 8px 12px;
            font: 700 12px Arial, Helvetica, sans-serif;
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
        }

        .company-text,
        .company-address {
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

        .document-date {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9.5px;
        }

        .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12mm;
            margin: 7mm 0;
        }

        .meta-box {
            border: 1px solid var(--line);
            padding: 4mm;
        }

        .meta-title,
        .section-title {
            margin: 0 0 3mm;
            color: var(--muted);
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .vendor-name,
        .meta-value {
            font-weight: 700;
        }

        .meta-line {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            min-height: 18px;
        }

        .meta-label,
        .subtext {
            color: var(--muted);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .item-table {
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
            text-align: left;
        }

        .item-table .center { text-align: center; }
        .item-table .right { text-align: right; }

        .item-code,
        .money,
        .quantity {
            font-family: "IBM Plex Mono", "Courier New", monospace;
        }

        .item-name {
            font-weight: 700;
        }

        .summary-area {
            display: grid;
            grid-template-columns: 1fr 72mm;
            gap: 8mm;
            margin-top: 7mm;
        }

        .notes {
            border: 1px solid var(--line);
            padding: 4mm;
        }

        .notes p {
            margin: 0;
            white-space: pre-line;
        }

        .totals {
            border: 1px solid var(--line);
            padding: 4mm;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px dotted #dfe3e8;
            padding: 3px 0;
        }

        .total-row:last-child {
            border-bottom: 0;
            border-top: 2px solid var(--ink);
            margin-top: 4px;
            padding-top: 7px;
            font-size: 13px;
            font-weight: 700;
        }

        .signatures {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8mm;
            margin-top: 16mm;
        }

        .signature {
            min-height: 28mm;
            border-top: 1px solid var(--ink);
            padding-top: 3mm;
            text-align: center;
        }

        .signature-name {
            display: block;
            margin-top: 16mm;
            font-weight: 700;
        }

        .signature-date {
            color: var(--muted);
            font-size: 9.5px;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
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
    <div class="toolbar no-print">
        <div class="toolbar-title">Preview Purchase Order</div>
        <div class="toolbar-actions">
            <button type="button" class="primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <button type="button" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <main class="document">
        @php $calcSubtotal = 0; @endphp
        <header class="document-header">
            <div class="company">
                <img src="{{ asset('images/logo-cropped.png') }}" alt="INDOFROZ" class="company-logo">
                <div>
                    <h1 class="company-name">PT. INDOFROZ PANGAN NUSA</h1>
                    <p class="company-text">Cold Storage &amp; Seafood Processing Industry</p>
                    <p class="company-address">Jalan Raya Gragal Rt.5 Rw.2, Dusun Kedungaron</p>
                    <p class="company-address">Desa Gajahbendo, Beji, Pasuruan, Jawa Timur 67154</p>
                    <p class="company-address">purchasing@indofroz.com</p>
                </div>
            </div>
            <div class="document-title">
                <h2>PURCHASE ORDER</h2>
                <div class="document-number">{{ $po->no_po }}</div>
                <div class="document-date">Tanggal {{ \Carbon\Carbon::parse($po->tanggal)->format('d/m/Y') }}</div>
            </div>
        </header>

        <section class="meta">
            <div class="meta-box">
                <h3 class="meta-title">Vendor / Supplier</h3>
                <div class="vendor-name">{{ $po->supplier->nama_supplier ?? '-' }}</div>
                <div class="subtext">Kontak: {{ $po->supplier->kontak ?? '-' }}</div>
                <div class="subtext">Alamat: {{ $po->supplier->alamat ?? '-' }}</div>
            </div>
            <div class="meta-box">
                <h3 class="meta-title">Informasi Pesanan</h3>
                <div class="meta-line">
                    <span class="meta-label">Syarat pembayaran</span>
                    <span class="meta-value">{{ $po->syarat_pembayaran ?? 'Net 30 Days' }}</span>
                </div>
                <div class="meta-line">
                    <span class="meta-label">Referensi PR</span>
                    <span class="meta-value">{{ $po->permintaanPembelian->no_pr ?? 'Direct PO' }}</span>
                </div>
                <div class="meta-line">
                    <span class="meta-label">Dibuat oleh</span>
                    <span class="meta-value">{{ $po->user->name ?? 'Purchasing' }}</span>
                </div>
            </div>
        </section>

        <h3 class="section-title">Rincian Barang</h3>
        <table class="item-table">
            <thead>
                <tr>
                    <th class="center" style="width: 28px;">No</th>
                    <th style="width: 72px;">Kode</th>
                    <th>Deskripsi Barang</th>
                    <th class="right" style="width: 82px;">Jumlah</th>
                    <th class="right" style="width: 100px;">Harga Satuan</th>
                    <th class="right" style="width: 100px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($po->details as $index => $detail)
                    @php
                        $itemSubtotal = $detail->subtotal > 0
                            ? $detail->subtotal
                            : ($detail->jumlah * $detail->harga_satuan);
                        $calcSubtotal += $itemSubtotal;
                    @endphp
                    <tr>
                        <td class="center" data-label="No">{{ $index + 1 }}</td>
                        <td class="item-code" data-label="Kode">{{ $detail->barang->kode_barang ?? '-' }}</td>
                        <td data-label="Barang">
                            <span class="item-name">{{ $detail->snapshot_nama_barang ?? ($detail->barang->nama_barang ?? '-') }}</span>
                        </td>
                        <td class="right quantity" data-label="Jumlah">{{ number_format($detail->jumlah, 2, ',', '.') }} {{ $detail->barang->satuan ?? '' }}</td>
                        <td class="right money" data-label="Harga Satuan">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="right money" data-label="Subtotal">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <section class="summary-area">
            <div class="notes">
                <h3 class="meta-title">Catatan dan Ketentuan</h3>
                <p>{{ $po->catatan ?? 'Kiriman harus disertai surat jalan dan PO ini. Faktur tagihan wajib mencantumkan nomor PO.' }}</p>
            </div>
            <div class="totals">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span class="money">Rp {{ number_format($po->subtotal > 0 ? $po->subtotal : $calcSubtotal, 0, ',', '.') }}</span>
                </div>
                @if($po->diskon > 0)
                    <div class="total-row">
                        <span>Diskon</span>
                        <span class="money">- Rp {{ number_format($po->diskon, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="total-row">
                    <span>PPN {{ number_format($po->pajak_persen ?? 11, 1) }}%</span>
                    <span class="money">Rp {{ number_format($po->pajak_nominal, 0, ',', '.') }}</span>
                </div>
                <div class="total-row">
                    <span>Total</span>
                    <span class="money">Rp {{ number_format($po->total_harga > 0 ? $po->total_harga : $calcSubtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>

        <section class="signatures">
            <div class="signature">
                <strong>Dibuat oleh / Purchasing</strong>
                <span class="signature-name">{{ $po->user->name ?? 'Staf Purchasing' }}</span>
                <span class="signature-date">{{ \Carbon\Carbon::parse($po->tanggal)->format('d/m/Y') }}</span>
            </div>
            <div class="signature">
                <strong>Disetujui oleh / Management</strong>
                <span class="signature-name">(Nama &amp; Tanda Tangan)</span>
                <span class="signature-date">Tanggal: ................</span>
            </div>
            <div class="signature">
                <strong>Konfirmasi / Supplier</strong>
                <span class="signature-name">{{ $po->supplier->nama_supplier ?? '-' }}</span>
                <span class="signature-date">Tanggal: ................</span>
            </div>
        </section>
    </main>
</body>
</html>
