<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrasiEkskul extends Model
{
    protected $table = 'registrasi_ekskul';
    protected $fillable = [
        'siswa_id', 'ekskul_id', 'jadwal_ekskul_id', 'status'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class);
    }

    public function jadwalEkskul()
    {
        return $this->belongsTo(JadwalEkskul::class);
    }

}
