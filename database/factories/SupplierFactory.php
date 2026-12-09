<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_supplier' => fake()->unique()->numerify('SUP-####'),
            'nama_pt'       => fake('id_ID')->company(),
            'email'         => fake()->unique()->companyEmail(),
            'telepon'       => fake('id_ID')->phoneNumber(),
            'alamat'        => fake('id_ID')->address(),
        ];
    }
}