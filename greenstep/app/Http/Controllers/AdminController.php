<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // halaman dashboard admin (tampilan buku), semua data awal dikirim sekali lewat window.ADMIN
    public function dashboard(Request $request)
    {
        $admin = DB::table('admin')->where('id_admin', $request->session()->get('id_admin'))->first();

        $data = [
            'admin'    => ['username' => $admin->username],
            'kategori' => DB::table('kategori')->orderBy('id_kategori')->get(),
            'berita'   => $this->daftarKonten('berita'),
            'artikel'  => $this->daftarKonten('artikel'),
            'misi'     => $this->daftarMisi(),
            'pengguna' => $this->daftarPengguna(),
            'csrf'     => csrf_token(),
        ];

        return view('admin', compact('data', 'admin'));
    }

    // admin cuma boleh MELIHAT pengguna (tidak ada tambah/ubah/hapus)
    public function pengguna()
    {
        return response()->json($this->daftarPengguna());
    }

    // ===== artikel dan berita (satu tabel, dibedakan kolom jenis) =====
    public function simpanKonten(Request $request)
    {
        $data = $this->validasiKonten($request, true);
        DB::table('artikel')->insert($data);

        return response()->json(['pesan' => ucfirst($data['jenis']) . ' berhasil ditambahkan.', 'data' => $this->daftarKonten($data['jenis'])]);
    }

    public function ubahKonten(Request $request, int $id)
    {
        $lama = DB::table('artikel')->where('id_artikel', $id)->first();
        if (!$lama) {
            return response()->json(['pesan' => 'Data tidak ditemukan.'], 404);
        }

        $data = $this->validasiKonten($request, false);
        DB::table('artikel')->where('id_artikel', $id)->update($data);

        return response()->json(['pesan' => ucfirst($lama->jenis) . ' berhasil diperbarui.', 'data' => $this->daftarKonten($lama->jenis)]);
    }

    public function hapusKonten(int $id)
    {
        $lama = DB::table('artikel')->where('id_artikel', $id)->first();
        if (!$lama) {
            return response()->json(['pesan' => 'Data tidak ditemukan.'], 404);
        }

        DB::table('artikel')->where('id_artikel', $id)->delete();

        return response()->json(['pesan' => ucfirst($lama->jenis) . ' berhasil dihapus.', 'data' => $this->daftarKonten($lama->jenis)]);
    }

    // ===== misi =====
    public function simpanMisi(Request $request)
    {
        DB::table('misi')->insert($this->validasiMisi($request));

        return response()->json(['pesan' => 'Misi berhasil ditambahkan.', 'data' => $this->daftarMisi()]);
    }

    public function ubahMisi(Request $request, int $id)
    {
        if (!DB::table('misi')->where('id_misi', $id)->exists()) {
            return response()->json(['pesan' => 'Misi tidak ditemukan.'], 404);
        }

        DB::transaction(function () use ($request, $id) {
            DB::table('misi')->where('id_misi', $id)->update($this->validasiMisi($request));
            $this->hitungUlangPoin(); // poin misi bisa berubah, total poin pengguna disesuaikan
        });

        return response()->json(['pesan' => 'Misi berhasil diperbarui.', 'data' => $this->daftarMisi()]);
    }

    public function hapusMisi(int $id)
    {
        if (!DB::table('misi')->where('id_misi', $id)->exists()) {
            return response()->json(['pesan' => 'Misi tidak ditemukan.'], 404);
        }

        DB::transaction(function () use ($id) {
            DB::table('misi')->where('id_misi', $id)->delete(); // log_misi ikut terhapus (ON DELETE CASCADE)
            $this->hitungUlangPoin();
        });

        return response()->json(['pesan' => 'Misi berhasil dihapus.', 'data' => $this->daftarMisi()]);
    }

    // ===== bantuan =====
    private function validasiKonten(Request $request, bool $baru): array
    {
        $aturan = [
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'judul'       => ['required', 'string', 'max:150'],
            'isi'         => ['required', 'string'],
            'tanggal'     => ['required', 'date'],
            'gambar_url'  => ['nullable', 'string', 'max:255'],
        ];
        if ($baru) {
            $aturan['jenis'] = ['required', 'in:artikel,berita'];
        }

        $data = $request->validate($aturan, [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists'   => 'Kategori tidak dikenal.',
            'judul.required'       => 'Judul wajib diisi.',
            'judul.max'            => 'Judul maksimal 150 karakter.',
            'isi.required'         => 'Isi wajib diisi.',
            'tanggal.required'     => 'Tanggal wajib diisi.',
            'tanggal.date'         => 'Format tanggal belum benar.',
            'gambar_url.max'       => 'Alamat gambar maksimal 255 karakter.',
            'jenis.required'       => 'Jenis wajib diisi.',
            'jenis.in'             => 'Jenis harus artikel atau berita.',
        ]);

        $data['gambar_url'] = ($data['gambar_url'] ?? '') === '' ? null : $data['gambar_url'];

        return $data;
    }

    private function validasiMisi(Request $request): array
    {
        return $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'judul'       => ['required', 'string', 'max:100'],
            'deskripsi'   => ['required', 'string'],
            'poin'        => ['required', 'integer', 'min:0', 'max:1000'],
        ], [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists'   => 'Kategori tidak dikenal.',
            'judul.required'       => 'Judul wajib diisi.',
            'judul.max'            => 'Judul maksimal 100 karakter.',
            'deskripsi.required'   => 'Deskripsi wajib diisi.',
            'poin.required'        => 'Poin wajib diisi.',
            'poin.integer'         => 'Poin harus berupa angka bulat.',
            'poin.min'             => 'Poin tidak boleh negatif.',
            'poin.max'             => 'Poin maksimal 1000.',
        ]);
    }

    // total_poin tiap pengguna = jumlah poin misi yang berstatus selesai
    private function hitungUlangPoin(): void
    {
        DB::statement("
            UPDATE pengguna SET total_poin = COALESCE((
                SELECT SUM(misi.poin)
                FROM log_misi
                JOIN misi ON misi.id_misi = log_misi.id_misi
                WHERE log_misi.id_pengguna = pengguna.id_pengguna AND log_misi.status = 'selesai'
            ), 0)
        ");
    }

    private function daftarKonten(string $jenis)
    {
        return DB::table('artikel')
            ->join('kategori', 'kategori.id_kategori', '=', 'artikel.id_kategori')
            ->where('artikel.jenis', $jenis)
            ->orderByDesc('artikel.tanggal')
            ->orderByDesc('artikel.id_artikel')
            ->select('artikel.*', 'kategori.nama_kategori')
            ->get();
    }

    private function daftarMisi()
    {
        return DB::table('misi')
            ->join('kategori', 'kategori.id_kategori', '=', 'misi.id_kategori')
            ->orderBy('misi.id_misi')
            ->select('misi.*', 'kategori.nama_kategori')
            ->get();
    }

    private function daftarPengguna()
    {
        return DB::table('pengguna')
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id_pengguna')
            ->get(['id_pengguna', 'nama', 'tanggal_daftar', 'total_poin']);
    }
}