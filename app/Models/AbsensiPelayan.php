<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsensiPelayan extends Model
{
    use HasFactory;

    protected $table = 'absensi_pelayans';
    protected $fillable = [
        'anggota_keluarga_id',
        'role_pelayan_id',
        'event_id',
        'tipe_kehadiran',
        'tanggal',
        'jam',
        'status'
    ];

    public function anggota()
    {
    return $this->belongsTo(AnggotaKeluarga::class, 'anggota_keluarga_id');
    }

    public function role()
    {
        return $this->belongsTo(RolePelayan::class, 'role_pelayan_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
