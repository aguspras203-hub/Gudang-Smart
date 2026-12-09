<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware: dipakai di route sebagai 'role:manager'
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // Pengguna yang belum login diarahkan ke halaman login beserta pesan peringatan
        $middleware->redirectGuestsTo(function (Request $request) {
            session()->flash('error', 'Anda harus login terlebih dahulu untuk mengakses halaman tersebut.');

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();