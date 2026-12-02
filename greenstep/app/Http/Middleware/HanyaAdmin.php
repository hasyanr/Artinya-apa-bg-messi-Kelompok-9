<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HanyaAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $id = $request->session()->get('id_admin');
        $ada = $id && DB::table('admin')->where('id_admin', $id)->exists();

        if (!$ada) {
            if ($request->expectsJson()) {
                return response()->json(['pesan' => 'Khusus admin. Silakan login dulu.'], 401);
            }
            return redirect('/login');
        }

        return $next($request);
    }
}