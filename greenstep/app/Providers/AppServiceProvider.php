<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // data yang dibutuhin home, about, dan activities: siapa yang login, misi, dan peringkat
        View::composer(['home', 'about', 'activities'], function ($view) {
            $id = session('id_pengguna');
            $user = $id ? DB::table('pengguna')->where('id_pengguna', $id)->first() : null;

            // sesi nyangkut ke akun yang sudah dihapus
            if ($id && !$user) {
                session()->forget('id_pengguna');
            }

            $misi = DB::table('misi')
                ->join('kategori', 'kategori.id_kategori', '=', 'misi.id_kategori')
                ->orderBy('misi.id_misi')
                ->get(['misi.id_misi as id', 'kategori.nama_kategori as tag', 'misi.judul', 'misi.deskripsi', 'misi.poin']);

            $selesai = $user
                ? DB::table('log_misi')->where('id_pengguna', $user->id_pengguna)->where('status', 'selesai')->pluck('id_misi')->map(fn ($v) => (int) $v)->values()
                : collect();

            $peringkat = DB::table('pengguna')
                ->orderByDesc('total_poin')->orderBy('id_pengguna')
                ->limit(10)
                ->get(['id_pengguna as id', 'nama', 'total_poin as poin']);

            // admin yang lagi login (kalau ada), dipakai tombol Dashboard di bar atas
            $idAdmin = session('id_admin');
            $admin = $idAdmin ? DB::table('admin')->where('id_admin', $idAdmin)->first() : null;
            if ($idAdmin && !$admin) {
                session()->forget('id_admin');
            }

            // info buat panel menu: artikel harian (ganti tiap hari) dan berita terbaru
            $hari = now('Asia/Jakarta')->dayOfYear;
            $daftarArtikel = DB::table('artikel')->where('jenis', 'artikel')->orderBy('id_artikel')->get(['id_artikel as id', 'judul']);
            $artikelHarian = $daftarArtikel->isEmpty() ? null : $daftarArtikel[$hari % $daftarArtikel->count()];
            $beritaBaru = DB::table('artikel')->where('jenis', 'berita')
                ->orderByDesc('tanggal')->orderByDesc('id_artikel')->first(['id_artikel as id', 'judul']);

            $view->with('gsAdmin', $admin);
            $view->with('gsUser', $user);
            $view->with('gs', [
                'user'      => $user ? ['id' => (int) $user->id_pengguna, 'nama' => $user->nama, 'poin' => (int) $user->total_poin] : null,
                'misi'      => $misi,
                'selesai'   => $selesai,
                'peringkat' => $peringkat,
                'csrf'      => csrf_token(),
                'info' => ['artikel' => $artikelHarian, 'berita' => $beritaBaru, 'hari' => $hari],
            ]);
        });
    }
}