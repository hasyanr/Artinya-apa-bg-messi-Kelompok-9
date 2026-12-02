<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

// fitur "ingat saya": kalau sesi sudah habis tapi cookie gs_ingat masih ada dan tokennya cocok,
// login dipulihkan otomatis tanpa minta password lagi
class PulihkanLogin
{
    public function handle(Request $request, Closure $next)
    {
        $sudahLogin = $request->session()->has('id_pengguna') || $request->session()->has('id_admin');
        $cookie = $request->cookie('gs_ingat');

        if (!$sudahLogin && is_string($cookie) && substr_count($cookie, '|') === 2) {
            [$peran, $id, $token] = explode('|', $cookie);

            $tabel = ['admin' => ['admin', 'id_admin'], 'pengguna' => ['pengguna', 'id_pengguna']][$peran] ?? null;

            if ($tabel) {
                $baris = DB::table($tabel[0])->where($tabel[1], (int) $id)->first();

                if ($baris && $baris->remember_token && hash_equals($baris->remember_token, hash('sha256', $token))) {
                    $request->session()->regenerate();
                    $request->session()->put($tabel[1], $baris->{$tabel[1]});
                } else {
                    // cookie nggak valid lagi, buang
                    Cookie::queue(Cookie::forget('gs_ingat'));
                }
            }
        }

        return $next($request);
    }
}