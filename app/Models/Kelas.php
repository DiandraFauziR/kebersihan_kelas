<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = [
        'nama_kelas',
        'wali_kelas'
    ];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'kelas_id');
    }

}
