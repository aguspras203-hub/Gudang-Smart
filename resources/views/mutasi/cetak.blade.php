<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Mutasi Stok #MTS-{{ str_pad($mutasi->id, 5, '0', STR_PAD_LEFT) }} - PT. BAJA NUSANTARA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            margin: 0;
            padding: 24px;
        }
        .sheet {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            padding: 36px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .brand h1 { margin: 0; color: #1e3a8a; font-size: 20px; letter-spacing: 0.3px; }
        .brand p { margin: 4px 0 0; font-size: 13px; color: #64748b; }
        .doc-info { text-align: right; }
        .doc-info h2 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .doc-info p { margin: 4px 0 0; font-size: 13px; color: #475569; }
        .meta { width: 100%; margin-bottom: 20px; font-size: 14px; }
        .meta td { padding: 4px 0; }
        .items { width: 100%; border-collapse: collapse; margin-bottom: 28px; font-size: 14px; }
        .items th, .items td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        .items th { background: #f8fafc; color: #0f172a; }
        .signatures { display: flex; justify-content: space-between; margin-top: 48px; text-align: center; font-size: 14px; }
        .sig-box { width: 200px; }
        .sig-line { margin-top: 64px; border-top: 1px solid #334155; padding-top: 6px; font-weight: bold; }
        .actions { max-width: 720px; margin: 0 auto 16px; display: flex; gap: 10px; justify-content: flex-end; }
        .btn { padding: 9px 16px; border: 0; border-radius: 6px; font-size: 14px; cursor: pointer; text-decoration: none; }
        .btn-print { background: #1e3a8a; color: #fff; }
        .btn-back { background: #e2e8f0; color: #1e293b; }

        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: 0; box-shadow: none; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('admin.mutasi.index') }}" class="btn btn-back">Kembali</a>
        <button onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand">
                <h1>PT. BAJA NUSANTARA</h1>
                <p>Sistem Manajemen Inventory &amp; Logistik Gudang</p>
            </div>
            <div class="doc-info">
                <h2>Bukti {{ $mutasi->jenis === 'masuk' ? 'Penerimaan Barang' : 'Pengeluaran / Surat Jalan' }}</h2>
                <p>No. Dokumen: <strong>MTS-{{ str_pad($mutasi->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
            </div>
        </div>

        <table class="meta">
            <tr>
                <td width="160"><strong>Tanggal Transaksi</strong></td>
                <td>: {{ $mutasi->tanggal->format('d F Y') }}</td>
            </tr>
            <tr>
                <td><strong>Jenis Mutasi</strong></td>
                <td>: Barang {{ ucfirst($mutasi->jenis) }}</td>
            </tr>
            <tr>
                <td><strong>Petugas Gudang</strong></td>
                <td>: {{ $mutasi->user?->name ?? '-' }} ({{ strtoupper($mutasi->user?->role ?? '-') }})</td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="140">Kode Barang</th>
                    <th>Nama Barang</th>
                    <th width="100">Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>{{ $mutasi->barang?->kode_barang ?? '-' }}</td>
                    <td>{{ $mutasi->barang?->nama_barang ?? '(Barang dihapus)' }}</td>
                    <td><strong>{{ number_format($mutasi->jumlah, 0, ',', '.') }}</strong></td>
                    <td>{{ $mutasi->keterangan ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="signatures">
            <div class="sig-box">
                <div>Dibuat Oleh,</div>
                <div class="sig-line">{{ $mutasi->user?->name ?? 'Petugas Gudang' }}</div>
            </div>
            <div class="sig-box">
                <div>Mengetahui / Penerima,</div>
                <div class="sig-line">Manager / Penerima Barang</div>
            </div>
        </div>
    </div>
</body>
</html>