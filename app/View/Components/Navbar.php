<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;

class Navbar extends Component
{
    public bool $terhubung;

    public function __construct()
    {
        // Cek status koneksi database sebagai "status koneksi sistem"
        try {
            DB::connection()->getPdo();
            $this->terhubung = true;
        } catch (\Throwable $e) {
            $this->terhubung = false;
        }
    }

    public function render(): View
    {
        return view('components.navbar');
    }
}