<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kegiatan',
        'dokumentasi',
        'catatan_pembimbing'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
