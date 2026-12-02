<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilApiController extends Controller
{
    private const FOTO_DEFAULT = 'img/profil/default.svg';

    // DELETE -> DELETE /api/profile/foto
    public function hapusFoto(Request $request)
    {
        $user = $request->user(); // pengguna pemilik token
        $lama = $user->foto_profil;

        if (!$lama) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kamu belum punya foto profil.',
                'data'    => null,
            ], 404);
        }

        // cuma file di img/profil yang boleh dihapus (bukan foto default)
        if ($lama === 'img/profil/' . basename($lama) && $lama !== self::FOTO_DEFAULT) {
            $path = public_path($lama);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $user->foto_profil = null;
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Foto profil berhasil dihapus.',
            'data'    => null,
        ], 200);
    }
}