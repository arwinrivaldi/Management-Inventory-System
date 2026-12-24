<?php

use App\Http\Middleware\CekSesiIdle;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\UrlPengguna;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api:__DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Auto-logout saat tidak dipakai, lalu segmen {pengguna} pada URL /{role}/{pengguna}/... (lihat App\Support\Rute)
        $middleware->web(append: [CekSesiIdle::class, UrlPengguna::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Token CSRF kedaluwarsa (419), biasanya karena sesi sudah berakhir:
        // arahkan ke login dengan popup "Sesi berakhir", bukan halaman "Page Expired".
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 || ! $e->getPrevious() instanceof TokenMismatchException) {
                return null;
            }

            $sudahLogout = ! auth()->check();

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'sesi_habis' => $sudahLogout,
                    'pesan' => $sudahLogout
                        ? 'Sesi Anda telah berakhir. Silakan login kembali.'
                        : 'Halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                    'redirect' => $sudahLogout ? route('login') : null,
                ], 419);
            }

            // Logout dari halaman lama (token basi) cukup diarahkan ke login.
            if ($sudahLogout || $request->routeIs('logout')) {
                if (! $sudahLogout) {
                    auth()->guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                return redirect()->route('login')->with('sesi_habis', (int) config('session.idle_timeout'));
            }

            return back()->withInput($request->except('password', 'password_confirmation', '_token'))
                ->with('error', 'Halaman sudah kedaluwarsa. Silakan ulangi lagi.');
        });
    })->create();
