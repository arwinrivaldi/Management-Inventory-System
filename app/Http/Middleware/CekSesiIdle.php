<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-logout bila user tidak beraktivitas selama config('session.idle_timeout') menit.
 *
 * Browser juga menghitung sendiri (popup peringatan + hitung mundur), tetapi pengecekan
 * di server tetap perlu: kalau tab ditutup / laptop tidur, request berikutnya setelah
 * batas waktu langsung dikeluarkan ke halaman login dengan popup "Sesi berakhir".
 */
class CekSesiIdle
{
    public const KUNCI = 'sesi_terakhir_aktif';

    public function handle(Request $request, Closure $next): Response
    {
        $menit = (int) config('session.idle_timeout');

        if ($menit <= 0 || ! $request->hasSession()) {
            return $next($request);
        }

        $session = $request->session();

        if (! Auth::check()) {
            $session->forget(self::KUNCI);

            return $next($request);
        }

        $terakhir = (int) $session->get(self::KUNCI, 0);

        if ($terakhir > 0 && (time() - $terakhir) > $menit * 60) {
            Auth::guard('web')->logout(); // ikut menghapus cookie "Ingat saya"
            $session->invalidate();
            $session->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'sesi_habis' => true,
                    'pesan' => 'Sesi Anda telah berakhir. Silakan login kembali.',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login')->with('sesi_habis', $menit);
        }

        $session->put(self::KUNCI, time());

        return $next($request);
    }
}
