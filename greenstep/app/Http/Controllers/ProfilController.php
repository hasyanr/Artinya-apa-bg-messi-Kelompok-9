<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    // foto bawaan kalau user belum upload (atau file-nya nggak ada)
    private const FOTO_DEFAULT = 'img/profil/default.svg';

    // halaman profil: ambil data user dan ringkasan misinya dari database
    public function show(Request $request)
    {
        // admin nggak punya halaman profil pengguna, profilnya ya dashboard
        if ($request->session()->has('id_admin')) {
            return redirect('/admin');
        }

        $id = $request->session()->get('id_pengguna');
        if (!$id) {
            return redirect('/login');
        }

        $user = DB::table('pengguna')->where('id_pengguna', $id)->first();
        if (!$user) {
            // akun sudah dihapus dari database, sesi dibersihkan
            $request->session()->invalidate();
            return redirect('/login');
        }

        // riwayat misi milik user ini
        $riwayat = DB::table('log_misi')
            ->join('misi', 'misi.id_misi', '=', 'log_misi.id_misi')
            ->join('kategori', 'kategori.id_kategori', '=', 'misi.id_kategori')
            ->where('log_misi.id_pengguna', $id)
            ->select('misi.judul', 'misi.poin', 'kategori.nama_kategori', 'log_misi.status', 'log_misi.tanggal_selesai')
            ->orderByDesc('log_misi.tanggal_selesai')
            ->orderBy('log_misi.id_log')
            ->get();

        $misiSelesai = $riwayat->where('status', 'selesai')->count();
        $totalMisi   = DB::table('misi')->count();
        $peringkat   = DB::table('pengguna')->where('total_poin', '>', $user->total_poin)->count() + 1;
        $jumlahUser  = DB::table('pengguna')->count();

        $foto = self::FOTO_DEFAULT;
        if ($user->foto_profil && file_exists(public_path($user->foto_profil))) {
            $foto = $user->foto_profil;
        }

        return view('profile', compact('user', 'riwayat', 'misiSelesai', 'totalMisi', 'peringkat', 'jumlahUser', 'foto'));
    }

    // upload foto profil, maksimal 1 MB
    public function foto(Request $request)
    {
        $id = $request->session()->get('id_pengguna');
        if (!$id) {
            return redirect('/login');
        }

        $request->validateWithBag('foto', [
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:1024'],
        ], [
            'foto.required' => 'Pilih fotonya dulu ya.',
            'foto.uploaded' => 'Foto gagal diupload. Pastikan ukurannya maksimal 1 MB.',
            'foto.mimes'    => 'Format foto harus JPG, PNG, WEBP, atau GIF.',
            'foto.max'      => 'Ukuran foto maksimal 1 MB.',
        ]);

        $file = $request->file('foto');
        $nama = $id . '-' . time() . '.' . $file->extension();

        if (!is_dir(public_path('img/profil'))) {
            mkdir(public_path('img/profil'), 0775, true);
        }
        $file->move(public_path('img/profil'), $nama);

        // hapus foto lama (kecuali foto default)
        $lama = DB::table('pengguna')->where('id_pengguna', $id)->value('foto_profil');
        if ($lama && $lama === 'img/profil/' . basename($lama) && $lama !== self::FOTO_DEFAULT) {
            $path = public_path($lama);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        DB::table('pengguna')->where('id_pengguna', $id)->update(['foto_profil' => 'img/profil/' . $nama]);

        return redirect('/profile')->with('status', 'Foto profil sudah diganti.');
    }

    // hapus foto profil
    public function hapusFoto(Request $request)
    {
        $id = $request->session()->get('id_pengguna');
        if (!$id) {
            return redirect('/login');
        }

        $lama = DB::table('pengguna')->where('id_pengguna', $id)->value('foto_profil');
        if (!$lama) {
            return redirect('/profile')->with('status', 'Kamu belum punya foto profil.');
        }

        // cuma file di img/profil yang boleh dihapus (bukan foto default)
        if ($lama === 'img/profil/' . basename($lama) && $lama !== self::FOTO_DEFAULT) {
            $path = public_path($lama);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        DB::table('pengguna')->where('id_pengguna', $id)->update(['foto_profil' => null]);

        return redirect('/profile')->with('status', 'Foto profil sudah dihapus.');
    }
}