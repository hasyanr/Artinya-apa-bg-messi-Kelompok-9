<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelApiController extends Controller
{
    // READ ALL -> GET /api/artikel
    public function index(Request $request)
    {
        $request->validate([
            'jenis'  => ['nullable', 'in:artikel,berita'],
            'limit'  => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ]);

        $query = $this->kueri()->orderByDesc('artikel.tanggal')->orderByDesc('artikel.id_artikel');

        if ($request->filled('jenis')) {
            $query->where('artikel.jenis', $request->query('jenis'));
        }

        $total = (clone $query)->count();

        if ($request->filled('limit')) {
            $query->limit((int) $request->query('limit'))->offset((int) $request->query('offset', 0));
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data artikel berhasil diambil.',
            'total'   => $total,
            'data'    => $query->get(),
        ], 200);
    }

    // READ BY ID -> GET /api/artikel/{id}
    public function show($id)
    {
        $artikel = $this->kueri()->where('artikel.id_artikel', $id)->first();
        if (!$artikel) {
            return $this->tidakAda();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail data artikel ditemukan.',
            'data'    => $artikel,
        ], 200);
    }

    // CREATE -> POST /api/artikel
    public function store(Request $request)
    {
        $artikel = Artikel::create($this->validasi($request));

        return response()->json([
            'status'  => 'success',
            'message' => 'Data artikel berhasil dibuat.',
            'data'    => $this->kueri()->where('artikel.id_artikel', $artikel->id_artikel)->first(),
        ], 201)->header('Location', url('/api/artikel/' . $artikel->id_artikel));
    }

    // UPDATE -> PUT /api/artikel/{id}
    public function update(Request $request, $id)
    {
        $artikel = Artikel::find($id);
        if (!$artikel) {
            return $this->tidakAda();
        }

        $artikel->update($this->validasi($request));

        return response()->json([
            'status'  => 'success',
            'message' => 'Data artikel berhasil diperbarui.',
            'data'    => $this->kueri()->where('artikel.id_artikel', $artikel->id_artikel)->first(),
        ], 200);
    }

    // DELETE -> DELETE /api/artikel/{id}
    public function destroy($id)
    {
        $artikel = Artikel::find($id);
        if (!$artikel) {
            return $this->tidakAda();
        }

        $artikel->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data artikel berhasil dihapus.',
            'data'    => null,
        ], 200);
    }

    private function kueri()
    {
        return Artikel::join('kategori', 'kategori.id_kategori', '=', 'artikel.id_kategori')
            ->select('artikel.*', 'kategori.nama_kategori');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'judul'       => ['required', 'string', 'max:150'],
            'isi'         => ['required', 'string'],
            'tanggal'     => ['required', 'date'],
            'jenis'       => ['required', 'in:artikel,berita'],
            'gambar_url'  => ['nullable', 'string', 'max:255'],
        ]);

        $data['gambar_url'] = ($data['gambar_url'] ?? '') === '' ? null : $data['gambar_url'];

        return $data;
    }

    private function tidakAda()
    {
        return response()->json([
            'status'  => 'error',
            'message' => 'Data artikel tidak ditemukan.',
            'data'    => null,
        ], 404);
    }
}