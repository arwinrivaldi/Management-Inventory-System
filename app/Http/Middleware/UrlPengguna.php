<?php

namespace App\Http\Middleware;

use App\Support\Rute;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengurus segmen {pengguna} di URL /{role}/{pengguna}/...
 *
 * - Mengisi default {pengguna} = nama user yang login, sehingga route() tidak perlu
 *   menyebutkannya satu per satu.
 * - Kalau nama di URL bukan milik user yang login (mis. diketik manual / link milik
 *   orang lain), GET diarahkan ke URL milik sendiri; selain GET ditolak.
 * - Segmen {pengguna} dibuang sebelum masuk controller, supaya parameter $id di
 *   controller tidak bergeser.
 */
class UrlPengguna
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $slug = Rute::slug();
        URL::defaults(['pengguna' => $slug]);

        $route = $request->route();

        if ($route && $route->hasParameter('pengguna')) {
            if ($route->parameter('pengguna') !== $slug) {
                if (! $request->isMethod('GET')) {
                    abort(403, 'URL ini bukan milik akun Anda.');
                }

                $parameter = array_merge($route->parameters(), ['pengguna' => $slug]);

                return redirect()->to(route($route->getName(), $parameter + $request->query()));
            }

            $route->forgetParameter('pengguna');
        }

        return $next($request);
    }
}
