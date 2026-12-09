<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSupplier   = Supplier::count();
        $totalBarang     = Barang::count();
        $totalStok       = Barang::sum('stok');
        $nilaiInventaris = Barang::sum(DB::raw('stok * harga_satuan'));

        // Daftar barang stok menipis (stok <= 5)
        $batasMinim      = 5;
        $jumlahStokMinim = Barang::where('stok', '<=', $batasMinim)->count();
        $barangMenipis   = Barang::with('kategori')
            ->where('stok', '<=', $batasMinim)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        // 5 aktivitas mutasi terakhir
        $mutasiTerbaru = MutasiStok::with(['barang', 'user'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Data grafik tren mutasi 7 hari terakhir
        $labels     = [];
        $dataMasuk  = [];
        $dataKeluar = [];

        for ($i = 6; $i >= 0; $i--) {
            $date        = now()->subDays($i);
            $dateStr     = $date->toDateString();
            $labels[]    = $date->format('d M');

            $dataMasuk[] = (int) MutasiStok::whereDate('tanggal', $dateStr)
                ->where('jenis', 'masuk')
                ->sum('jumlah');

            $dataKeluar[] = (int) MutasiStok::whereDate('tanggal', $dateStr)
                ->where('jenis', 'keluar')
                ->sum('jumlah');
        }

        return view('dashboard', compact(
            'totalSupplier',
            'totalBarang',
            'totalStok',
            'nilaiInventaris',
            'jumlahStokMinim',
            'barangMenipis',
            'mutasiTerbaru',
            'labels',
            'dataMasuk',
            'dataKeluar'
        ));
    }
}