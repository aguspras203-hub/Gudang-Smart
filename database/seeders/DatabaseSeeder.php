<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 2 akun untuk pengujian hak akses (password keduanya: password)
        User::create([
            'name'     => 'Manager Gudang',
            'email'    => 'manager@gudangsmart.test',
            'password' => 'password',
            'role'     => 'manager',
        ]);

        User::create([
            'name'     => 'Staff Gudang',
            'email'    => 'staff@gudangsmart.test',
            'password' => 'password',
            'role'     => 'staff',
        ]);

        // 5 data kategori barang
        $kategori = [
            ['kode_kategori' => 'KTG-001', 'nama_kategori' => 'Bahan Baku'],
            ['kode_kategori' => 'KTG-002', 'nama_kategori' => 'Komponen Mesin'],
            ['kode_kategori' => 'KTG-003', 'nama_kategori' => 'Peralatan Kerja'],
            ['kode_kategori' => 'KTG-004', 'nama_kategori' => 'Alat Keselamatan (APD)'],
            ['kode_kategori' => 'KTG-005', 'nama_kategori' => 'Barang Jadi'],
        ];

        foreach ($kategori as $data) {
            KategoriBarang::create($data);
        }

        // 10 data supplier
        Supplier::factory()->count(10)->create();

        // 20 data barang (kategori dan supplier diambil acak dari data di atas)
        Barang::factory()->count(20)->create();
    }
}