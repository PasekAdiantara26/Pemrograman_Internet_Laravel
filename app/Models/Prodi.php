<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = ['nama', 'ide_fakultas'];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'ide_fakultas');
    }

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'ide_prodi');
    }
}

