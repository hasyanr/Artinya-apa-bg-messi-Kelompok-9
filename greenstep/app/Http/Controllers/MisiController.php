<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MisiController extends Controller
{
    // tandai misi selesai: catat di log_misi dan tambah poin user
    public function selesai(Request $request, int $id)
    {
        $idUser = $request->user()?->id_pengguna ?? $request->session()->get('id_pengguna');
        if (!$idUser) {
            return response()->json(['pesan' => 'Harus login dulu.'], 401);
        }

        $misi = DB::table('misi')->where('id_misi', $id)->first();
        if (!$misi) {
            return response()->json(['pesan' => 'Misi tidak ditemukan.'], 404);
        }

        $poin = DB::transaction(function () use ($idUser, $misi) {
            $log = DB::table('log_misi')
                ->where('id_pengguna', $idUser)->where('id_misi', $misi->id_misi)
                ->lockForUpdate()->first();

            // kalau sudah selesai, poin nggak ditambah lagi
            if (!$log || $log->status !== 'selesai') {
                DB::table('log_misi')->updateOrInsert(
                    ['id_pengguna' => $idUser, 'id_misi' => $misi->id_misi],
                    ['status' => 'selesai', 'tanggal_selesai' => now('Asia/Jakarta')->toDateString()]
                );
                DB::table('pengguna')->where('id_pengguna', $idUser)->increment('total_poin', $misi->poin);
            }

            return (int) DB::table('pengguna')->where('id_pengguna', $idUser)->value('total_poin');
        });

        return response()->json(['id' => (int) $misi->id_misi, 'poin' => $poin]);
    }

    // tombol "Ulangi dari Awal": hapus progres misi milik user yang login dan poinnya jadi 0
    public function reset(Request $request)
    {
        $idUser = $request->user()?->id_pengguna ?? $request->session()->get('id_pengguna');
        if (!$idUser) {
            return response()->json(['pesan' => 'Harus login dulu.'], 401);
        }

        DB::transaction(function () use ($idUser) {
            DB::table('log_misi')->where('id_pengguna', $idUser)->delete();
            DB::table('pengguna')->where('id_pengguna', $idUser)->update(['total_poin' => 0]);
        });

        return response()->json(['poin' => 0]);
    }
}