<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $fillable = [
        'nama_kriteria',
        'bobot'
    ];

    public function details()
    {
        return $this->hasMany(DetailPenilaian::class);
    }
}
