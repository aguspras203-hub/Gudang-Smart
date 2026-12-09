<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    public function index()
    {
        $kategori = KategoriBarang::withCount('barang')
            ->orderBy('nama_kategori')
            ->get();

        // Saran kode kategori berikutnya (mis. KTG-006)
        $nextNumber = (KategoriBarang::max('id') ?? 0) + 1;
        $kodeSaran  = 'KTG-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('kategori.index', compact('kategori', 'kodeSaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:20', 'unique:kategori_barang,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_barang,nama_kategori'],
        ], [
            'kode_kategori.required' => 'Kode kategori wajib diisi.',
            'kode_kategori.unique'   => 'Kode kategori sudah digunakan.',
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada.',
        ]);

        KategoriBarang::create($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function destroy(KategoriBarang $kategori)
    {
        if ($kategori->barang()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang terdaftar.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }
}