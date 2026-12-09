<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Redirect jika pengguna sudah login saat mengakses rute guest (/login, /register, dll)
        $middleware->redirectUsersTo(function () {
            if (auth()->check() && auth()->user()->hasRole('admin')) {
                return route('admin.dashboard');
            }
            return route('home');
        });

        // Redirect tamu yang belum login saat mengakses rute auth
        $middleware->redirectGuestsTo('/login');

        // Kecualikan endpoint live chat dari proteksi CSRF agar tidak terjadi error 419 saat interaksi real-time
        $middleware->validateCsrfTokens(except: [
            'chat',
            'chat/*',
            'admin/chat/*',
        ]);

        // Alias middleware Spatie Permission
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Tangani error 419 Page Expired (CSRF Token Mismatch / Multiple Tabs) secara halus
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if (auth()->check()) {
                if (auth()->user()->hasRole('admin')) {
                    return redirect()->route('admin.dashboard')->with('info', 'Sesi aktif di dashboard Admin.');
                }
                return redirect()->route('home')->with('info', 'Sesi Anda aktif di halaman web.');
            }

            return redirect()->route('login')->with('error', 'Sesi halaman telah kedaluwarsa. Silakan masuk kembali.');
        });
    })->create();
