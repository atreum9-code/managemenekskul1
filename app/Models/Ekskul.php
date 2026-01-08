<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekskul extends Model
{
    protected $table = 'ekskul';
    protected $fillable = [
        'nama', 'nama_instruktur', 'jam_mulai', 'jam_selesai'
    ];

    public function jadwalEkskul()
    {
        return $this->hasMany(JadwalEkskul::class);
    }
}
