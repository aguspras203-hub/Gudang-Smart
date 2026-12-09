<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MutasiStokController extends Controller
{
    private function buildFilterQuery(Request $request)
    {
        $query = MutasiStok::with(['barang', 'user'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis') && in_array($request->jenis, ['masuk', 'keluar'])) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $mutasi = $this->buildFilterQuery($request)->paginate(10)->withQueryString();

        return view('mutasi.index', compact('mutasi'));
    }

    public function laporan(Request $request)
    {
        $baseQuery = $this->buildFilterQuery($request);

        // Ringkasan Statistik
        $totalTransaksi = (clone $baseQuery)->count();
        $totalMasuk     = (clone $baseQuery)->where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar    = (clone $baseQuery)->where('jenis', 'keluar')->sum('jumlah');
        $selisihBersih  = $totalMasuk - $totalKeluar;

        // Rekap per Petugas (aman tanpa relasi mutasiStok di User.php)
        $mutasiPerUser = MutasiStok::selectRaw("
                user_id,
                COUNT(*) as total_transaksi,
                SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as unit_masuk,
                SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as unit_keluar
            ")
            ->when($request->filled('dari_tanggal'), fn ($q) => $q->whereDate('tanggal', '>=', $request->dari_tanggal))
            ->when($request->filled('sampai_tanggal'), fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai_tanggal))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $rekapPetugas = User::orderBy('name')->get()->map(function ($user) use ($mutasiPerUser) {
            $stat = $mutasiPerUser->get($user->id);
            $user->total_transaksi = $stat->total_transaksi ?? 0;
            $user->unit_masuk      = $stat->unit_masuk ?? 0;
            $user->unit_keluar     = $stat->unit_keluar ?? 0;
            return $user;
        });

        $daftarPetugas = User::orderBy('name')->get(['id', 'name', 'role']);
        $riwayat       = $baseQuery->paginate(15)->withQueryString();

        return view('mutasi.laporan', compact(
            'riwayat',
            'totalTransaksi',
            'totalMasuk',
            'totalKeluar',
            'selisihBersih',
            'rekapPetugas',
            'daftarPetugas'
        ));
    }

    public function export(Request $request)
    {
        $rows     = $this->buildFilterQuery($request)->get();
        $filename = 'laporan-mutasi-stok-' . now()->format('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($rows) {
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta charset="UTF-8"></head>';
            echo '<body>';
            echo '<table border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 12pt;">';
            echo '<tr><th colspan="8" style="font-size: 14pt; font-weight: bold; text-align: left; background-color: #f1f5f9;">PT. BAJA NUSANTARA - LAPORAN MUTASI STOK GUDANG</th></tr>';
            echo '<tr><td colspan="8" style="font-size: 10pt; color: #475569;">Dicetak pada: ' . now()->format('d-m-Y H:i') . '</td></tr>';
            echo '<tr style="background-color: #1e3a8a; color: #ffffff; font-weight: bold;">
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                  </tr>';

            foreach ($rows as $i => $item) {
                $bgJenis = $item->jenis === 'masuk' ? '#dcfce7' : '#fee2e2';
                $colorJenis = $item->jenis === 'masuk' ? '#166534' : '#991b1b';

                echo '<tr>';
                echo '<td align="center">' . ($i + 1) . '</td>';
                echo '<td align="center">' . e($item->tanggal->format('d-m-Y')) . '</td>';
                echo '<td>' . e($item->barang?->kode_barang ?? '-') . '</td>';
                echo '<td>' . e($item->barang?->nama_barang ?? '(dihapus)') . '</td>';
                echo '<td align="center" style="background-color: ' . $bgJenis . '; color: ' . $colorJenis . '; font-weight: bold;">' . strtoupper($item->jenis) . '</td>';
                echo '<td align="right">' . (int) $item->jumlah . '</td>';
                echo '<td>' . e($item->user?->name ?? '-') . '</td>';
                echo '<td>' . e($item->keterangan ?? '-') . '</td>';
                echo '</tr>';
            }

            echo '</table>';
            echo '</body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get(['id', 'kode_barang', 'nama_barang', 'stok']);

        return view('mutasi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id'  => ['required', Rule::exists('barang', 'id')->whereNull('deleted_at')],
            'jenis'      => ['required', Rule::in(['masuk', 'keluar'])],
            'jumlah'     => ['required', 'integer', 'min:1'],
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'barang_id.required' => 'Barang wajib dipilih.',
            'barang_id.exists'   => 'Barang tidak valid.',
            'jenis.required'     => 'Jenis mutasi wajib dipilih.',
            'jumlah.required'    => 'Jumlah wajib diisi.',
            'jumlah.integer'     => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min'         => 'Jumlah minimal 1.',
            'tanggal.required'   => 'Tanggal wajib diisi.',
        ]);

        $pesanError = null;

        DB::transaction(function () use ($data, &$pesanError) {
            $barang = Barang::lockForUpdate()->findOrFail($data['barang_id']);

            if ($data['jenis'] === 'keluar' && $data['jumlah'] > $barang->stok) {
                $pesanError = 'Stok tidak mencukupi. Stok ' . $barang->nama_barang . ' tersisa ' . $barang->stok . '.';
                return;
            }

            if ($data['jenis'] === 'masuk') {
                $barang->increment('stok', $data['jumlah']);
            } else {
                $barang->decrement('stok', $data['jumlah']);
            }

            MutasiStok::create($data + ['user_id' => auth()->id()]);
        });

        if ($pesanError) {
            return back()->withInput()->withErrors(['jumlah' => $pesanError]);
        }

        return redirect()->route('admin.mutasi.index')
            ->with('success', 'Transaksi barang ' . $data['jenis'] . ' berhasil dicatat.');
    }

    public function cetak(MutasiStok $mutasi)
    {
        $mutasi->load(['barang', 'user']);

        return view('mutasi.cetak', compact('mutasi'));
    }
}