@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h1 style="margin: 0 0 4px;">Dashboard Inventory</h1>
            <p style="margin: 0; color: #64748b;">Ringkasan operasional dan status stok gudang terkini.</p>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('admin.mutasi.create') }}" class="btn btn-primary">+ Catat Mutasi Stok</a>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Katalog Barang</a>
            @if (auth()->user()?->isManager())
                <a href="{{ route('admin.barang.create') }}" class="btn" style="background: #0f172a; color: #fff; text-decoration: none;">+ Barang Baru</a>
            @endif
        </div>
    </div>

    <!-- Kartu KPI Utama -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="card" style="border-left: 4px solid #1e3a8a;">
            <h3 style="margin: 0 0 8px; font-size: 13px; color: #64748b; text-transform: uppercase;">Total Jenis Barang</h3>
            <h2 style="margin: 0; font-size: 26px; color: #0f172a;">{{ number_format($totalBarang, 0, ',', '.') }}</h2>
            <span style="font-size: 12px; color: #64748b;">Dari {{ number_format($totalSupplier, 0, ',', '.') }} supplier aktif</span>
        </div>

        <div class="card" style="border-left: 4px solid #0284c7;">
            <h3 style="margin: 0 0 8px; font-size: 13px; color: #64748b; text-transform: uppercase;">Total Stok Fisik</h3>
            <h2 style="margin: 0; font-size: 26px; color: #0f172a;">{{ number_format($totalStok, 0, ',', '.') }} <small style="font-size: 14px; font-weight: normal; color: #64748b;">unit</small></h2>
            <span style="font-size: 12px; color: #64748b;">Akumulasi seluruh item gudang</span>
        </div>

        @if (auth()->user()?->isManager())
            <div class="card" style="border-left: 4px solid #15803d;">
                <h3 style="margin: 0 0 8px; font-size: 13px; color: #64748b; text-transform: uppercase;">Estimasi Nilai Aset</h3>
                <h2 style="margin: 0; font-size: 22px; color: #15803d;">Rp {{ number_format($nilaiInventaris, 0, ',', '.') }}</h2>
                <span style="font-size: 12px; color: #64748b;">Total valuasi stok tersedia</span>
            </div>
        @endif

        <div class="card" style="border-left: 4px solid {{ $jumlahStokMinim > 0 ? '#dc2626' : '#16a34a' }};">
            <h3 style="margin: 0 0 8px; font-size: 13px; color: #64748b; text-transform: uppercase;">Perlu Restock (&le; 5)</h3>
            <h2 style="margin: 0; font-size: 26px; color: {{ $jumlahStokMinim > 0 ? '#dc2626' : '#16a34a' }};">
                {{ number_format($jumlahStokMinim, 0, ',', '.') }} <small style="font-size: 14px; font-weight: normal;">item</small>
            </h2>
            <span style="font-size: 12px; color: #64748b;">
                {{ $jumlahStokMinim > 0 ? 'Segera lakukan pengadaan ulang' : 'Semua stok dalam batas aman' }}
            </span>
        </div>
    </div>

    <!-- Baris Tengah: Grafik Tren & Peringatan Stok Menipis -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
        <!-- Grafik Tren Mutasi -->
        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <h3 style="margin: 0; font-size: 16px; color: #0f172a;">Tren Mutasi Stok (7 Hari Terakhir)</h3>
                <span style="font-size: 12px; color: #64748b;">Unit Masuk vs Keluar</span>
            </div>
            <div style="position: relative; height: 240px;">
                <canvas id="mutasiChart"></canvas>
            </div>
        </div>

        <!-- Daftar Barang Stok Menipis -->
        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                    <h3 style="margin: 0; font-size: 16px; color: #0f172a;">Peringatan Stok Menipis</h3>
                    <a href="{{ route('admin.barang.index', ['status_stok' => 'menipis']) }}" style="font-size: 13px; color: #1e3a8a; text-decoration: none; font-weight: bold;">Lihat Semua &rarr;</a>
                </div>

                @if ($barangMenipis->isEmpty())
                    <div style="padding: 32px 16px; text-align: center; color: #64748b; background: #f8fafc; border-radius: 8px; font-size: 14px;">
                        Tidak ada barang dengan stok menipis saat ini.
                    </div>
                @else
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                        <thead>
                            <tr style="border-bottom: 1px solid #e2e8f0; color: #64748b; text-align: left;">
                                <th style="padding: 8px 4px;">Barang</th>
                                <th style="padding: 8px 4px;">Kategori</th>
                                <th style="padding: 8px 4px; text-align: right;">Sisa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangMenipis as $item)
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 9px 4px;">
                                        <strong>{{ $item->nama_barang }}</strong><br>
                                        <span style="font-size: 11px; color: #64748b;">{{ $item->kode_barang }}</span>
                                    </td>
                                    <td style="padding: 9px 4px; color: #475569;">{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                                    <td style="padding: 9px 4px; text-align: right;">
                                        @if ($item->stok === 0)
                                            <span style="padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; background: #fee2e2; color: #991b1b;">0 (Habis)</span>
                                        @else
                                            <span style="padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; background: #fef3c7; color: #92400e;">{{ $item->stok }} unit</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <!-- Baris Bawah: 5 Aktivitas Mutasi Terbaru -->
    <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <h3 style="margin: 0; font-size: 16px; color: #0f172a;">Aktivitas Mutasi Stok Terbaru</h3>
            <a href="{{ route('admin.mutasi.index') }}" style="font-size: 13px; color: #1e3a8a; text-decoration: none; font-weight: bold;">Semua Riwayat &rarr;</a>
        </div>

        <div class="table-wrap" style="box-shadow: none; border: 0; padding: 0;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutasiTerbaru as $m)
                        <tr>
                            <td>{{ $m->tanggal->format('d-m-Y') }}</td>
                            <td>{{ $m->barang?->kode_barang }} - {{ $m->barang?->nama_barang ?? '(dihapus)' }}</td>
                            <td>
                                @if ($m->jenis === 'masuk')
                                    <span class="badge badge-masuk">Masuk</span>
                                @else
                                    <span class="badge badge-keluar">Keluar</span>
                                @endif
                            </td>
                            <td><strong>{{ number_format($m->jumlah, 0, ',', '.') }}</strong></td>
                            <td>{{ $m->user?->name ?? '-' }}</td>
                            <td>{{ $m->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada aktivitas mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('mutasiChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: @json($dataMasuk),
                            backgroundColor: '#16a34a',
                            borderRadius: 6
                        },
                        {
                            label: 'Barang Keluar',
                            data: @json($dataKeluar),
                            backgroundColor: '#dc2626',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        });
    </script>
@endsection