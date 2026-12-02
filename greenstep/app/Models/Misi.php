<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Misi extends Model
{
    protected $table = 'misi';
    protected $primaryKey = 'id_misi';
    public $timestamps = false;

    protected $fillable = ['id_kategori', 'judul', 'deskripsi', 'poin'];

    public static function hitungUlangPoin(): void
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
}