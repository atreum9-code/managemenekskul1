<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nama', 'nis', 'email', 'no_hp', 'rombel_id'
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

        public function rombel()
        {
            return $this->belongsTo(\App\Models\Rombel::class);
        }
}
