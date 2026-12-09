<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pemakaian di route: ->middleware('role:manager')
     * atau lebih dari satu peran: ->middleware('role:manager,staff')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login / sesi habis
        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Sesi Anda tidak ditemukan. Silakan login terlebih dahulu.');
        }

        // Sudah login, tetapi peran tidak sesuai dengan yang diizinkan
        if (! in_array($user->role, $roles, true)) {
            return redirect()->route('login')
                ->with('error', 'Akses ditolak: peran "' . $user->role . '" tidak memiliki izin untuk membuka halaman tersebut.');
        }

        return $next($request);
    }
}