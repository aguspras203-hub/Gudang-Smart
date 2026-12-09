<?php

namespace Database\Factories;

use App\Models\KategoriBarang;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_barang'  => fake()->unique()->numerify('BRG-####'),
            'kategori_id'  => KategoriBarang::inRandomOrder()->value('id'),
            'supplier_id'  => Supplier::inRandomOrder()->value('id'),
            'nama_barang'  => fake()->unique()->randomElement([
                'Baut Baja M8', 'Mur Baja M8', 'Bearing 6204', 'Kabel NYY 4x10',
                'Oli Hidrolik 20L', 'Sarung Tangan Safety', 'Helm Safety',
                'Pelat Besi 3mm', 'Pipa PVC 3 Inch', 'Cat Epoksi 5kg',
                'Kawat Las E6013', 'Gerinda Tangan', 'Mata Bor HSS 10mm',
                'Selang Hidrolik 1/2 Inch', 'Sensor Proximity', 'Motor Listrik 1HP',
                'Conveyor Belt 1m', 'Kunci Pas Set', 'Lampu LED Industri',
                'Gembok Gudang', 'Sepatu Safety', 'Masker Respirator',
                'Kompresor Mini', 'Timbangan Digital',
            ]),
            'stok'         => fake()->numberBetween(0, 500),
            'harga_satuan' => fake()->numberBetween(5, 5000) * 1000,
        ];
    }
}