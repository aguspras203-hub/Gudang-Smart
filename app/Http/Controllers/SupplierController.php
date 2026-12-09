<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $suppliers = Supplier::withCount('barang')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_pt', 'like', "%{$search}%")
                      ->orWhere('kode_supplier', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_pt')
            ->paginate(10)
            ->withQueryString();

        return view('supplier.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        Supplier::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        $barang = $supplier->barang()->with('kategori')->orderBy('nama_barang')->get();

        return view('supplier.show', compact('supplier', 'barang'));
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($request->validate($this->rules($supplier), $this->messages()));

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    // Soft delete. Supplier yang masih punya barang tidak boleh dihapus.
    public function destroy(Supplier $supplier)
    {
        if ($supplier->barang()->exists()) {
            return redirect()->route('admin.suppliers.index')
                ->with('error', 'Supplier tidak dapat dihapus karena masih memiliki data barang.');
        }

        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }

    private function rules(?Supplier $supplier = null): array
    {
        return [
            'kode_supplier' => [
                'required', 'string', 'max:10',
                Rule::unique('suppliers', 'kode_supplier')->ignore($supplier),
            ],
            'nama_pt' => ['required', 'string', 'min:3', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'alamat'  => ['required', 'string'],
        ];
    }

    private function messages(): array
    {
        return [
            'kode_supplier.required' => 'Kode supplier wajib diisi.',
            'kode_supplier.max'      => 'Kode supplier maksimal 10 karakter.',
            'kode_supplier.unique'   => 'Kode supplier sudah digunakan.',
            'nama_pt.required'       => 'Nama PT wajib diisi.',
            'nama_pt.min'            => 'Nama PT minimal 3 karakter.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'telepon.required'       => 'Telepon wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
        ];
    }
}