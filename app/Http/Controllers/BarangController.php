<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search      = trim((string) $request->query('search', ''));
        $kategoriId  = $request->query('kategori_id');
        $statusStok  = $request->query('status_stok');
        $batasMinim  = 5;

        $barang = Barang::with(['supplier', 'kategori'])      // Eager loading (anti N+1)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {   // Search nama atau kode
                    $q->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($statusStok === 'menipis', fn ($query) => $query->where('stok', '<=', $batasMinim))
            ->orderBy('nama_barang')
            ->paginate(10)                                    // Pagination 10 data
            ->withQueryString();

        $kategori         = KategoriBarang::orderBy('nama_kategori')->get();
        $jumlahStokMinim  = Barang::where('stok', '<=', $batasMinim)->count();

        return view('barang.index', compact('barang', 'kategori', 'search', 'kategoriId', 'statusStok', 'jumlahStokMinim', 'batasMinim'));
    }

    public function create()
    {
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();
        $supplier = Supplier::orderBy('nama_pt')->get();

        return view('barang.create', compact('kategori', 'supplier'));
    }

    public function store(StoreBarangRequest $request)
    {
        Barang::create($request->validated());

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load(['supplier', 'kategori']);

        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();
        $supplier = Supplier::orderBy('nama_pt')->get();

        return view('barang.edit', compact('barang', 'kategori', 'supplier'));
    }

    public function update(UpdateBarangRequest $request, Barang $barang)
    {
        $barang->update($request->validated());

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Soft delete: data hanya ditandai terhapus (kolom deleted_at terisi)
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang dipindahkan ke tempat sampah.');
    }

    // Menampilkan data yang terhapus sementara
    public function trash()
    {
        $barang = Barang::onlyTrashed()
            ->with(['supplier', 'kategori'])
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('barang.trash', compact('barang'));
    }

    // Memulihkan data
    public function restore($id)
    {
        $barang = Barang::onlyTrashed()->findOrFail($id);
        $barang->restore();

        return redirect()->route('admin.barang.trash')
            ->with('success', 'Barang berhasil dipulihkan.');
    }

    // Menghapus permanen
    public function forceDelete($id)
    {
        $barang = Barang::onlyTrashed()->findOrFail($id);

        try {
            $barang->forceDelete();
        } catch (QueryException $e) {
            return redirect()->route('admin.barang.trash')
                ->with('error', 'Barang tidak dapat dihapus permanen karena masih memiliki riwayat mutasi stok.');
        }

        return redirect()->route('admin.barang.trash')
            ->with('success', 'Barang dihapus permanen.');
    }
}