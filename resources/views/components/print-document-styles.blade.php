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

    * { box-sizing: border-box; }

    body {
        margin: 0;
        background: #eef1f4;
        color: var(--ink);
        font-family: "IBM Plex Sans", "Segoe UI", sans-serif;
        font-size: 12px;
        line-height: 1.42;
    }

    .print-toolbar {
        width: 210mm;
        margin: 12mm auto 5mm;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .print-toolbar-title {
        font-size: 13px;
        font-weight: 700;
    }

    .print-toolbar-actions {
        display: flex;
        gap: 8px;
    }

    .print-toolbar button {
        min-height: 38px;
        border: 1px solid #bbc3cf;
        border-radius: 6px;
        background: #fff;
        color: var(--ink);
        padding: 8px 12px;
        font: 700 12px Arial, Helvetica, sans-serif;
        cursor: pointer;
    }

    .print-toolbar button.primary {
        border-color: var(--ink);
        background: var(--ink);
        color: #fff;
    }

    .print-document {
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto 12mm;
        padding: 12mm 14mm 10mm;
        background: #fff;
        border: 1px solid #cfd5dd;
    }

    .print-header {
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: start;
        padding-bottom: 7mm;
        border-bottom: 2px solid var(--ink);
    }

    .print-company {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .print-company-logo {
        width: 58px;
        height: 58px;
        object-fit: contain;
    }

    .print-company-name {
        margin: 0 0 3px;
        font-size: 17px;
        line-height: 1.1;
    }

    .print-company-label,
    .print-company-address,
    .print-muted {
        margin: 0;
        color: var(--muted);
        font-size: 9.5px;
    }

    .print-document-title {
        max-width: 72mm;
        text-align: right;
    }

    .print-document-title h2 {
        margin: 2px 0 5px;
        font-size: 16px;
        line-height: 1.15;
    }

    .print-document-number {
        font-family: "IBM Plex Mono", "Courier New", monospace;
        font-size: 12px;
        font-weight: 700;
    }

    .print-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12mm;
        margin: 7mm 0;
    }

    .print-meta-box {
        border: 1px solid var(--line);
        padding: 4mm;
    }

    .print-meta-title,
    .print-section-title {
        margin: 0 0 3mm;
        color: var(--muted);
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .print-meta-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        min-height: 18px;
    }

    .print-meta-label {
        color: var(--muted);
    }

    .print-meta-value,
    .print-strong {
        font-weight: 700;
    }

    .print-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 10.5px;
    }

    .print-table th,
    .print-table td {
        border: 1px solid var(--line);
        padding: 7px 6px;
        vertical-align: top;
    }

    .print-table th {
        background: var(--soft);
        font-size: 9.5px;
        text-align: left;
    }

    .print-table .center { text-align: center; }
    .print-table .right { text-align: right; }

    .print-mono {
        font-family: "IBM Plex Mono", "Courier New", monospace;
    }

    .print-status {
        display: inline-block;
        border: 1px solid #9bb9a7;
        border-radius: 4px;
        padding: 3px 7px;
        color: var(--green);
        background: #edf6f1;
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .print-signatures {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8mm;
        margin-top: 16mm;
    }

    .print-signature {
        min-height: 28mm;
        border-top: 1px solid var(--ink);
        padding-top: 3mm;
        text-align: center;
        font-size: 10.5px;
    }

    .print-signature-name {
        display: block;
        margin-top: 16mm;
        font-weight: 700;
    }

    .print-footer-note {
        display: flex;
        justify-content: space-between;
        margin-top: 7mm;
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
        .print-document,
        .document,
        .print-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0;
            border: 0;
            padding: 12mm 14mm 10mm;
        }
    }
</style>
