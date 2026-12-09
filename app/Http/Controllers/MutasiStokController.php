<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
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

    public function export(Request $request)
    {
        $rows     = $this->buildFilterQuery($request)->get();
        $filename = 'laporan-mutasi-stok-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar karakter terbaca rapi saat dibuka di Microsoft Excel
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['No', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Jenis', 'Jumlah', 'Petugas', 'Keterangan'], ';');

            foreach ($rows as $i => $item) {
                fputcsv($out, [
                    $i + 1,
                    $item->tanggal->format('d-m-Y'),
                    $item->barang?->kode_barang ?? '-',
                    $item->barang?->nama_barang ?? '(dihapus)',
                    strtoupper($item->jenis),
                    $item->jumlah,
                    $item->user?->name ?? '-',
                    $item->keterangan ?? '-',
                ], ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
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