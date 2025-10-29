<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // kolom yang boleh diisi
    protected $fillable = ['nim', 'nama', 'ide_prodi'];

    // relasi ke tabel prodi (banyak mahasiswa punya satu prodi)
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ide_prodi');
    }
}