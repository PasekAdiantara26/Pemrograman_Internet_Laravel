<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $fillable = ['nama'];

    public function prodis()
    {
        return $this->hasMany(Prodi::class, 'ide_fakultas');
    }
}

