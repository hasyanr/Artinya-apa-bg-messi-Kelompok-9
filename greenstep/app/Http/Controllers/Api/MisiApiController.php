<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Misi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MisiApiController extends Controller
{
    // READ ALL -> GET /api/misi
    public function index(Request $request)
    {
        $request->validate([
            'limit'  => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ]);

        $query = $this->kueri()->orderBy('misi.id_misi');
        $total = Misi::count();

        if ($request->filled('limit')) {
            $query->limit((int) $request->query('limit'))->offset((int) $request->query('offset', 0));
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data misi berhasil diambil.',
            'total'   => $total,
            'data'    => $query->get(),
        ], 200);
    }

    // READ BY ID -> GET /api/misi/{id}
    public function show($id)
    {
        $misi = $this->kueri()->where('misi.id_misi', $id)->first();
        if (!$misi) {
            return $this->tidakAda();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail data misi ditemukan.',
            'data'    => $misi,
        ], 200);
    }

    // CREATE -> POST /api/misi
    public function store(Request $request)
    {
        $misi = Misi::create($this->validasi($request));

        return response()->json([
            'status'  => 'success',
            'message' => 'Data misi berhasil dibuat.',
            'data'    => $this->kueri()->where('misi.id_misi', $misi->id_misi)->first(),
        ], 201)->header('Location', url('/api/misi/' . $misi->id_misi));
    }

    // UPDATE -> PUT /api/misi/{id}
    public function update(Request $request, $id)
    {
        $misi = Misi::find($id);
        if (!$misi) {
            return $this->tidakAda();
        }

        $data = $this->validasi($request);

        DB::transaction(function () use ($misi, $data) {
            $misi->update($data);
            Misi::hitungUlangPoin(); // poin misi bisa berubah jd total poin pengguna ikut disesuaikan
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Data misi berhasil diperbarui.',
            'data'    => $this->kueri()->where('misi.id_misi', $misi->id_misi)->first(),
        ], 200);
    }

    // DELETE -> DELETE /api/misi/{id}
    public function destroy($id)
    {
        $misi = Misi::find($id);
        if (!$misi) {
            return $this->tidakAda();
        }

        DB::transaction(function () use ($misi) {
            $misi->delete(); // log_misi ikut terhapus (ON DELETE CASCADE)
            Misi::hitungUlangPoin();
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Data misi berhasil dihapus.',
            'data'    => null,
        ], 200);
    }

    private function kueri()
    {
        return Misi::join('kategori', 'kategori.id_kategori', '=', 'misi.id_kategori')
            ->select('misi.*', 'kategori.nama_kategori');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'judul'       => ['required', 'string', 'max:100'],
            'deskripsi'   => ['required', 'string'],
            'poin'        => ['required', 'integer', 'min:0', 'max:1000'],
        ]);
    }

    private function tidakAda()
    {
        return response()->json([
            'status'  => 'error',
            'message' => 'Data misi tidak ditemukan.',
            'data'    => null,
        ], 404);
    }
}