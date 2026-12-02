<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikel';
    protected $primaryKey = 'id_artikel';
    public $timestamps = false;

    protected $fillable = ['id_kategori', 'judul', 'isi', 'gambar_url', 'jenis', 'tanggal'];
}