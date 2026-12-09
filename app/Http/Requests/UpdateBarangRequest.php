<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateBarangRequest extends StoreBarangRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['kode_barang'] = [
            'required',
            'string',
            'max:10',
            Rule::unique('barang', 'kode_barang')->ignore($this->route('barang')),
        ];

        return $rules;
    }
}